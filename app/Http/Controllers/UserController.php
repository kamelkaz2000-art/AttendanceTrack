<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['role', 'department'])
            ->search(
                $request->search,
                $request->department,
                $request->role,
                $request->status
            )
            ->paginate(5)
            ->withQueryString();

        $departments = Department::all();
        $roles = Role::all();

        // إذا كان الطلب AJAX نرجع جدول المستخدمين فقط
        if ($request->ajax()) {
            return view('users.partials.table', compact('users', 'departments', 'roles'));
        }

        return view('users.index', compact('users', 'departments', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        $departments = Department::all();

        return view('users.create', compact('roles', 'departments'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $role = Role::findOrFail($data['role_id']);

        if (session('role') !== 'system_admin' && $role->role_name === 'system_admin') {
            abort(403, 'ليس لديك صلاحية إضافة مدير النظام');
        }

        if (in_array($role->role_name, ['system_admin', 'student'], true)) {
            $data['department_id'] = null;
        } else {
            $request->validate([
                'department_id' => 'required|exists:departments,id',
            ]);
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('users', 'public');
        }

        $data['status'] = 'active';

        $user = User::create($data);

        ActivityLog::record(
            'user_created',
            "تمت إضافة المستخدم {$user->full_name}",
            $user->id,
            User::class
        );

        return redirect()->route('users.index')
            ->with('success', 'تمت إضافة المستخدم بنجاح');
    }

    public function show($id)
    {
        $user = User::with(['role', 'department'])->findOrFail($id);

        return view('users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        $departments = Department::all();

        return view('users.edit', compact('user', 'roles', 'departments'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validated();

        // حماية حساب مدير النظام الأساسي
        if ($user->role?->role_name === 'system_admin') {

            if (session('role') !== 'system_admin') {
                abort(403, 'لا يمكن تعديل حساب مدير النظام إلا بواسطة مدير النظام');
            }

            // منع تغيير دور أي حساب مدير نظام
            $data['role_id'] = $user->role_id;
        }

        $role = Role::findOrFail($data['role_id']);

        if (session('role') !== 'system_admin' && $role->role_name === 'system_admin') {
            abort(403, 'ليس لديك صلاحية تعيين دور مدير النظام');
        }

        if (in_array($role->role_name, ['system_admin', 'student'], true)) {
            $data['department_id'] = null;
        } else {
            $request->validate([
                'department_id' => 'required|exists:departments,id',
            ], [
                'department_id.required' => 'يجب اختيار القسم',
                'department_id.exists' => 'القسم المحدد غير موجود',
            ]);
        }



        // إذا لم يتم إدخال كلمة مرور جديدة، لا نغيّر القديمة
        if (empty($data['password'] ?? null)) {
            unset($data['password']);
        }

        // حفظ الصورة الجديدة وحذف القديمة
        if ($request->hasFile('photo')) {

            $oldPhoto = $user->photo;

            $newPhoto = $request->file('photo')->store('users', 'public');

            $data['photo'] = $newPhoto;

            // حذف الصورة القديمة بعد نجاح حفظ الصورة الجديدة
            if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        $user->update($data);

        // تسجيل نشاط تعديل المستخدم
        ActivityLog::record(
            'user_updated',
            "تم تعديل بيانات المستخدم {$user->full_name}",
            $user->id,
            User::class
        );

        return redirect()->route('users.index')
            ->with('success', 'تم تعديل المستخدم بنجاح');
    }


public function destroy($id)
{
    $user = User::findOrFail($id);

    // منع حذف مدير النظام
    if ($user->role?->role_name === 'system_admin') {
        abort(403, 'لا يمكن حذف حساب مدير النظام');
    }

    // منع حذف المعلم إذا كان مرتبطاً ببيانات أكاديمية
    if ($user->role?->role_name === 'teacher') {

        if (
            $user->courses()->exists() ||
            $user->sections()->exists() ||
            $user->lectures()->exists()
        ) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف المعلم لأنه مرتبط بمقررات أو شعب أو محاضرات');
        }
    }

    // منع حذف الطالب إذا كان لديه بيانات أكاديمية
    if ($user->role?->role_name === 'student') {

        $student = $user->student;

        if (
            $student &&
            (
                $student->studentSections()->exists() ||
                $student->attendances()->exists() ||
                $student->grades()->exists()
            )
        ) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف الطالب لأنه مرتبط بتسجيلات شعب أو حضور أو درجات');
        }
    }

    // حذف مؤقت للحساب
    $user->delete();

    // تسجيل عملية الحذف في سجل النشاطات
    ActivityLog::record(
        'user_deleted',
        "تم حذف المستخدم مؤقتاً {$user->full_name}",
        $user->id,
        User::class
    );

    return redirect()->route('users.index')
        ->with('success', 'تم حذف المستخدم بنجاح');
}

public function trashed()
{
    $users = User::onlyTrashed()
        ->with(['role', 'department'])
        ->latest()
        ->paginate(10);

    return view('users.trashed', compact('users'));
}



public function restore($id)
{
    $user = User::onlyTrashed()->findOrFail($id);

    if ($user->role?->role_name === 'system_admin') {
        abort(403, 'لا يمكن استعادة حساب مدير النظام من هذه العملية');
    }

    $user->restore();

    ActivityLog::record(
        'user_restored',
        "تم استعادة المستخدم {$user->full_name}",
        $user->id,
        User::class
    );

    return redirect()->route('users.trashed')
        ->with('success', 'تم استعادة المستخدم بنجاح');
}



public function forceDelete($id)
{
    $user = User::onlyTrashed()->findOrFail($id);

    if ($user->role?->role_name === 'system_admin') {
        abort(403, 'لا يمكن حذف حساب مدير النظام نهائياً');
    }

    $userName = $user->full_name;
    $userId = $user->id;

    $user->forceDelete();

    ActivityLog::record(
        'user_force_deleted',
        "تم حذف المستخدم نهائياً {$userName}",
        $userId,
        User::class
    );

    return redirect()->route('users.trashed')
        ->with('success', 'تم حذف المستخدم نهائياً');
}



public function toggleStatus($id)
{
    $user = User::findOrFail($id);

    if ($user->role?->role_name === 'system_admin') {
        abort(403, 'لا يمكن تغيير حالة حساب مدير النظام');
    }

    $oldStatus = $user->status;

    $user->status = $user->status === 'active' ? 'inactive' : 'active';
    $user->save();

    ActivityLog::record(
        'user_status_changed',
        "تم تغيير حالة المستخدم {$user->full_name} من {$oldStatus} إلى {$user->status}",
        $user->id,
        User::class
    );

    return redirect()->route('users.index')
        ->with('success', 'تم تغيير حالة المستخدم');
}

    /*
    public function dashboard()
    {
        $totalUsers = User::whereNull('deleted_at')->count();

        $activeUsers = User::where('status', 'active')->count();

        $inactiveUsers = User::where('status', 'inactive')->count();

        $totalRoles = Role::count();

        $totalDepartments = Department::count();

        $departmentUsers = Department::withCount([
            'users as total' => function ($query) {
                $query->whereNull('deleted_at');
            }
        ])->get();

        return view('users.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'totalRoles',
            'totalDepartments',
            'departmentUsers'
        ));
    }
    */

    public function dashboard()
    {
        // عدد المستخدمين
        $totalUsers = DB::table('users')
            ->whereNull('deleted_at')
            ->count();

        // عدد المستخدمين النشطين
        $activeUsers = DB::table('users')
            ->whereNull('deleted_at')
            ->where('status', 'active')
            ->count();

        // عدد المستخدمين غير النشطين
        $inactiveUsers = DB::table('users')
            ->whereNull('deleted_at')
            ->where('status', 'inactive')
            ->count();

        // عدد الأدوار
        $totalRoles = DB::table('roles')->count();

        // عدد الأقسام
        $totalDepartments = DB::table('departments')->count();

        // عدد المستخدمين في كل قسم
        $departmentUsers = DB::table('users')
            ->join('departments', 'users.department_id', '=', 'departments.id')
            ->whereNull('users.deleted_at')
            ->select('departments.department_name', DB::raw('count(users.id) as total'))
            ->groupBy('departments.id', 'departments.department_name')
            ->get();

        return view('users.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'totalRoles',
            'totalDepartments',
            'departmentUsers'
        ));
    }
}
