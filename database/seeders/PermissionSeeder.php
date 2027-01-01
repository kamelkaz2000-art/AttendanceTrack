<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $allModules = [
            'المواد',
            'الطلاب',
            'الحضور',
            'الامتحانات والدرجات',
        ];

        $actions = [
            'عرض',
            'إضافة',
            'تعديل',
            'حذف',
        ];

        // صلاحيات إدارة المستخدمين
        $userPermissions = [
            'إضافة مستخدم',
            'عرض المستخدمين',
            'تعديل مستخدم',
            'حذف مستخدم',
            'تغيير حالة مستخدم',
            'البحث عن المستخدمين',
            'عرض تفاصيل المستخدم',
        ];

        $permissions = [
            'system_admin' => $userPermissions,

            'department_manager' => $userPermissions,

            'department_employee' => [
                'إضافة مستخدم',
                'عرض المستخدمين',
                'تعديل مستخدم',
                'البحث عن المستخدمين',
                'عرض تفاصيل المستخدم',
            ],
        ];

        // صلاحيات مدير النظام لباقي الأقسام
        foreach ($allModules as $module) {
            foreach ($actions as $action) {
                $permissions['system_admin'][] = $action . ' ' . $module;
            }
        }

        $permissions['system_admin'][] = 'إدارة الأدوار';
        $permissions['system_admin'][] = 'إدارة الصلاحيات';

        foreach ($permissions as $roleName => $rolePermissions) {
            $role = Role::where('role_name', $roleName)->first();

            if (!$role) {
                continue;
            }

            // حذف أسماء الصلاحيات القديمة المتعارضة لمدير النظام
            if ($roleName === 'system_admin') {
                Permission::where('role_id', $role->id)
                    ->whereIn('permission_name', [
                        'إضافة المستخدمين',
                        'تعديل المستخدمين',
                        'حذف المستخدمين',
                    ])
                    ->delete();
            }

            // إزالة صلاحيات المستخدمين غير المسموحة
            if (in_array($roleName, [
                'department_manager',
                'department_employee',
            ])) {
                $allowedUserPermissions = array_intersect(
                    $userPermissions,
                    $rolePermissions
                );

                Permission::where('role_id', $role->id)
                    ->whereIn('permission_name', $userPermissions)
                    ->whereNotIn('permission_name', $allowedUserPermissions)
                    ->delete();
            }

            // إضافة الصلاحيات المطلوبة دون تكرار
            foreach (array_unique($rolePermissions) as $permissionName) {
                Permission::firstOrCreate([
                    'permission_name' => $permissionName,
                    'role_id' => $role->id,
                ]);
            }
        }
    }
}