<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{

    public function index()
    {
        $users = User::with(['role', 'department'])->get();

        return view('users.index', compact('users'));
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

        User::create($data);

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

        if ($user->username === 'admin') {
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
            ]);
        }

        // جلب دور المستخدم الحالي من Session
        $currentRole = session('role');

        // التحقق من حالة المستخدم داخل Controller
        if (in_array($currentRole, ['system_admin', 'department_manager'], true)) {
            $statusData = $request->validate([
                'status' => 'required|in:active,inactive',
            ]);

            $data['status'] = $statusData['status'];
        }

        // إذا لم يتم إدخال كلمة مرور جديدة، لا نغيّر القديمة
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // حفظ الصورة الجديدة إذا تم اختيارها
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('users', 'public');
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'تم تعديل المستخدم بنجاح');
    }

    public function destroy($id)
    {
        // جلب دور المستخدم الحالي من Session
        $currentRole = session('role');

        if (!in_array($currentRole, ['system_admin', 'department_manager'], true)) {
            abort(403, 'ليس لديك صلاحية حذف المستخدمين');
        }

        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'تم حذف المستخدم بنجاح');
    }

    public function toggleStatus($id)
    {
        // جلب دور المستخدم الحالي من Session
        $currentRole = session('role');

        if (!in_array($currentRole, ['system_admin', 'department_manager'], true)) {
            abort(403, 'ليس لديك صلاحية تغيير حالة المستخدم');
        }

        $user = User::findOrFail($id);

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'تم تغيير حالة المستخدم');
    }

    public function dashboard()
    {
        $totalUsers = User::count();

        $activeUsers = User::where('status', 'active')->count();

        $inactiveUsers = User::where('status', 'inactive')->count();

        $totalRoles = Role::count();

        $totalDepartments = Department::count();

        return view('users.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'totalRoles',
            'totalDepartments'
        ));
    }
}
