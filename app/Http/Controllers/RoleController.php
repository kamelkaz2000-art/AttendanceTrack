<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * عرض جميع الأدوار.
     */
    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])
            ->orderBy('id')
            ->get();

        return view('roles.index', compact('roles'));
    }

    /**
     * عرض صفحة إضافة دور.
     */
    public function create()
    {
        return view('roles.create');
    }

    /**
     * حفظ دور جديد.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_name' => ['required', 'string', 'max:50', 'unique:roles,role_name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Role::create($validated);

        return redirect()
            ->route('roles.index')
            ->with('success', 'تمت إضافة الدور بنجاح');
    }

    /**
     * عرض صفحة تعديل دور.
     */
    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    /**
     * تحديث بيانات الدور.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'role_name' => [
                'required',
                'string',
                'max:50',
                'unique:roles,role_name,' . $role->id,
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        // منع تغيير أسماء الأدوار الأساسية.
        $basicRoles = [
            'system_admin',
            'department_manager',
            'department_employee',
            'student',
            'teacher',
        ];

        if (
            in_array($role->role_name, $basicRoles, true) &&
            $validated['role_name'] !== $role->role_name
        ) {
            return back()
                ->withErrors(['role_name' => 'لا يمكن تغيير اسم دور أساسي في النظام'])
                ->withInput();
        }

        $role->update($validated);

        return redirect()
            ->route('roles.index')
            ->with('success', 'تم تعديل الدور بنجاح');
    }

    /**
     * حذف دور.
     */
    public function destroy(Role $role)
    {
        $basicRoles = [
            'system_admin',
            'department_manager',
            'department_employee',
            'student',
            'teacher',
        ];

        // منع حذف الأدوار الأساسية.
        if (in_array($role->role_name, $basicRoles, true)) {
            return back()
                ->with('error', 'لا يمكن حذف دور أساسي في النظام');
        }

        // منع حذف دور مرتبط بمستخدمين أو صلاحيات.
        if ($role->users()->exists() || $role->permissions()->exists()) {
            return back()
                ->with('error', 'لا يمكن حذف الدور لأنه مرتبط بمستخدمين أو صلاحيات');
        }

        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'تم حذف الدور بنجاح');
    }
}
