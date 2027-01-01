<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;


// اختبار الاتصال بقاعدة البيانات
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();

        return response()->json([
            'status' => 'success',
            'message' => 'تم الاتصال بقاعدة البيانات بنجاح',
            'database' => DB::connection()->getDatabaseName()
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => 'error',
            'message' => 'فشل الاتصال بقاعدة البيانات',
            'error' => $e->getMessage()
        ], 500);
    }
});


// الصفحة الرئيسية
Route::get('/', function () {
    return redirect()->route('login');
});


// تسجيل الدخول
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');


// تسجيل الخروج
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// لوحة تحكم مدير النظام
Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['role:system_admin'])
    ->name('dashboard');


// إدارة الصلاحيات والأدوار - مدير النظام فقط
Route::middleware(['role:system_admin'])->group(function () {

    // إدارة الصلاحيات
    Route::get('/permissions', [PermissionController::class, 'index'])
        ->name('permissions.index');

    Route::get('/permissions/create', [PermissionController::class, 'create'])
        ->name('permissions.create');

    Route::post('/permissions', [PermissionController::class, 'store'])
        ->name('permissions.store');

    Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])
        ->name('permissions.edit');

    Route::put('/permissions/{permission}', [PermissionController::class, 'update'])
        ->name('permissions.update');

    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])
        ->name('permissions.destroy');

        // توزيع الصلاحيات على الأدوار
Route::get('/permissions/roles', [PermissionController::class, 'manageRoles'])
    ->name('permissions.roles');

Route::put('/permissions/roles/{role}', [PermissionController::class, 'updateRolePermissions'])
    ->name('permissions.roles.update');

    // إدارة الأدوار
    Route::get('/roles', [RoleController::class, 'index'])
        ->name('roles.index');

    Route::get('/roles/create', [RoleController::class, 'create'])
        ->name('roles.create');

    Route::post('/roles', [RoleController::class, 'store'])
        ->name('roles.store');

    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->name('roles.edit');

    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->name('roles.update');

    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->name('roles.destroy');
});


// القسم المشترك وإدارة المستخدمين
Route::middleware([
    'role:system_admin,department_manager,department_employee',
    'department:قسم المستخدمين',
])->group(function () {

    // لوحة تحكم إدارة المستخدمين
    Route::get('/users/dashboard', [UserController::class, 'dashboard'])
        ->middleware('permission:عرض المستخدمين')
        ->name('users.dashboard');

    // عرض جميع المستخدمين
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('permission:عرض المستخدمين')
        ->name('users.index');

    // صفحة إضافة مستخدم
    Route::get('/users/create', [UserController::class, 'create'])
        ->middleware('permission:إضافة مستخدم')
        ->name('users.create');

    // حفظ مستخدم جديد
    Route::post('/users', [UserController::class, 'store'])
        ->middleware('permission:إضافة مستخدم')
        ->name('users.store');

    // عرض المستخدمين المحذوفين مؤقتاً
    Route::get('/users/trashed', [UserController::class, 'trashed'])
        ->middleware('permission:حذف مستخدم')
        ->name('users.trashed');

    // استعادة المستخدم المحذوف
    Route::patch('/users/{id}/restore', [UserController::class, 'restore'])
        ->middleware('permission:حذف مستخدم')
        ->name('users.restore');

    // حذف المستخدم نهائياً
    Route::delete('/users/trashed/{id}/force-delete', [UserController::class, 'forceDelete'])
        ->middleware('permission:حذف مستخدم')
        ->name('users.forceDelete');

    // حذف المستخدم
    Route::delete('/users/{id}', [UserController::class, 'destroy'])
        ->middleware('permission:حذف مستخدم')
        ->name('users.destroy');

    // تغيير حالة المستخدم
    Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])
        ->middleware('permission:تغيير حالة مستخدم')
        ->name('users.toggleStatus');

    // تعديل مستخدم
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])
        ->middleware('permission:تعديل مستخدم')
        ->name('users.edit');

    // عرض تفاصيل مستخدم
    Route::get('/users/{id}', [UserController::class, 'show'])
        ->middleware('permission:عرض تفاصيل المستخدم')
        ->name('users.show');

    // تحديث بيانات مستخدم
    Route::put('/users/{id}', [UserController::class, 'update'])
        ->middleware('permission:تعديل مستخدم')
        ->name('users.update');
});


// سجل النشاطات
Route::get('/activity-logs', [ActivityLogController::class, 'index'])
    ->middleware('permission:عرض المستخدمين')
    ->name('activity_logs.index');