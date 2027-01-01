<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    /**
     * عرض جميع الصلاحيات.
     */
    public function index()
    {
        $permissions = Permission::with('role')
            ->orderBy('permission_name')
            ->get();

        return view('permissions.index', compact('permissions'));
    }

    /**
     * عرض صفحة إضافة صلاحية.
     */
    public function create()
    {
        $roles = Role::orderBy('id')->get();

        return view('permissions.create', compact('roles'));
    }

    /**
     * حفظ صلاحية جديدة.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'permission_name' => ['required', 'string', 'max:100'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        // منع إنشاء صلاحية باسم صلاحية أساسية.
        if (in_array($validated['permission_name'], $this->basicPermissions(), true)) {
            return back()
                ->withErrors(['permission_name' => 'هذه صلاحية أساسية وموجودة ضمن النظام'])
                ->withInput();
        }

        $exists = Permission::where('permission_name', $validated['permission_name'])
            ->where('role_id', $validated['role_id'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['permission_name' => 'هذه الصلاحية موجودة لهذا الدور مسبقاً'])
                ->withInput();
        }

        Permission::create($validated);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'تمت إضافة الصلاحية بنجاح');
    }

    /**
     * عرض صفحة تعديل صلاحية.
     */
    public function edit(Permission $permission)
    {
        $roles = Role::orderBy('id')->get();

        return view('permissions.edit', compact('permission', 'roles'));
    }

    /**
     * تحديث صلاحية.
     */
    public function update(Request $request, Permission $permission)
    {
        // منع تعديل الصلاحيات الأساسية.
        if (in_array($permission->permission_name, $this->basicPermissions(), true)) {
            return redirect()
                ->route('permissions.index')
                ->with('error', 'لا يمكن تعديل الصلاحيات الأساسية');
        }

        $validated = $request->validate([
            'permission_name' => ['required', 'string', 'max:100'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        // منع تحويل صلاحية مخصصة إلى اسم صلاحية أساسية.
        if (in_array($validated['permission_name'], $this->basicPermissions(), true)) {
            return back()
                ->withErrors(['permission_name' => 'لا يمكن استخدام اسم صلاحية أساسية'])
                ->withInput();
        }

        $exists = Permission::where('permission_name', $validated['permission_name'])
            ->where('role_id', $validated['role_id'])
            ->where('id', '!=', $permission->id)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['permission_name' => 'هذه الصلاحية موجودة لهذا الدور مسبقاً'])
                ->withInput();
        }

        $permission->update($validated);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'تم تعديل الصلاحية بنجاح');
    }

    /**
     * حذف صلاحية.
     */
    public function destroy(Permission $permission)
    {
        // منع حذف الصلاحيات الأساسية.
        if (in_array($permission->permission_name, $this->basicPermissions(), true)) {
            return redirect()
                ->route('permissions.index')
                ->with('error', 'لا يمكن حذف الصلاحيات الأساسية');
        }

        $permission->delete();

        return redirect()
            ->route('permissions.index')
            ->with('success', 'تم حذف الصلاحية بنجاح');
    }

    /**
     * عرض صفحة توزيع الصلاحيات على الأدوار.
     */
    public function manageRoles()
{
    $roles = Role::with('permissions')
        ->orderBy('id')
        ->get();

    // جلب الصلاحيات الأساسية والمخصصة من قاعدة البيانات
    $availablePermissions = Permission::select('permission_name')
        ->distinct()
        ->pluck('permission_name')
        ->merge($this->basicPermissions())
        ->unique()
        ->values();

    return view('permissions.roles', compact(
        'roles',
        'availablePermissions'
    ));
}

    /**
     * تحديث صلاحيات دور معين.
     */
    public function updateRolePermissions(Request $request, Role $role)
{
    if ($role->role_name === 'system_admin') {
        return back()->with('error', 'لا يمكن تعديل صلاحيات مدير النظام');
    }

    $availablePermissions = Permission::select('permission_name')
        ->distinct()
        ->pluck('permission_name')
        ->merge($this->basicPermissions())
        ->unique()
        ->values()
        ->toArray();

    $validated = $request->validate([
        'permissions' => ['nullable', 'array'],
        'permissions.*' => ['string', 'max:100'],
    ]);

    $selectedPermissions = $validated['permissions'] ?? [];

    foreach ($selectedPermissions as $permission) {
        if (!in_array($permission, $availablePermissions, true)) {
            return back()
                ->with('error', 'توجد صلاحية غير معروفة')
                ->withInput();
        }
    }

    DB::transaction(function () use ($role, $selectedPermissions, $availablePermissions) {

        // حذف الصلاحيات المعروضة لهذا الدور فقط
        Permission::where('role_id', $role->id)
            ->whereIn('permission_name', $availablePermissions)
            ->delete();

        // إضافة الصلاحيات المحددة
        foreach ($selectedPermissions as $permissionName) {
            Permission::create([
                'permission_name' => $permissionName,
                'role_id' => $role->id,
            ]);
        }
    });

    return redirect()
        ->route('permissions.roles')
        ->with('success', 'تم تحديث صلاحيات الدور بنجاح');
}

    /**
     * الصلاحيات الأساسية المتاحة.
     */
    private function basicPermissions(): array
    {
        return [
            'عرض المستخدمين',
            'إضافة مستخدم',
            'تعديل مستخدم',
            'حذف مستخدم',
            'تغيير حالة مستخدم',
            'البحث عن المستخدمين',
            'عرض تفاصيل المستخدم',

            'عرض المواد',
            'إضافة المواد',
            'تعديل المواد',
            'حذف المواد',

            'عرض الطلاب',
            'إضافة الطلاب',
            'تعديل الطلاب',
            'حذف الطلاب',

            'عرض الحضور',
            'إضافة الحضور',
            'تعديل الحضور',
            'حذف الحضور',

            'عرض الامتحانات والدرجات',
            'إضافة الامتحانات والدرجات',
            'تعديل الامتحانات والدرجات',
            'حذف الامتحانات والدرجات',
        ];
    }
}