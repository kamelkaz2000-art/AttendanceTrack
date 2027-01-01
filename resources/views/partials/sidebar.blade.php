
<aside id="app-sidebar"
    class="fixed inset-y-0 right-0 z-50 w-64 shrink-0 bg-slate-900 text-slate-200
           min-h-full transform translate-x-full transition-transform duration-300 ease-in-out
           md:static md:translate-x-0 md:z-auto">

    <div class="px-6 py-6 border-b border-slate-700">
        <p class="text-xs text-slate-400 mb-2">القائمة الرئيسية</p>
        <h2 class="text-lg font-bold text-white">نظام الإدارة</h2>
    </div>

    <nav class="p-4 space-y-2">

        @php
            $user = Auth::user();
            $roleName = $user->role?->role_name;
            $departmentName = $user->department?->department_name;

            $isSystemAdmin = $roleName === 'system_admin';

            $hasPermission = function ($permission) use ($user, $isSystemAdmin) {
                if ($isSystemAdmin) {
                    return true;
                }

                return $user->role?->permissions
                    ->contains('permission_name', $permission) ?? false;
            };
        @endphp

        {{-- لوحة تحكم النظام: مدير النظام فقط --}}
        @if ($isSystemAdmin)
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('dashboard') ? 'bg-blue-700 text-white' : 'hover:bg-slate-800' }}">
                <span>🏠</span>
                <span>لوحة تحكم النظام</span>
            </a>
        @endif

        {{-- إدارة الصلاحيات: مدير النظام فقط --}}
        @if ($isSystemAdmin)
            <a href="{{ route('permissions.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('permissions.index', 'permissions.create', 'permissions.edit') ? 'bg-blue-700 text-white' : 'hover:bg-slate-800' }}">
                <span>🔐</span>
                <span>إدارة الصلاحيات</span>
            </a>

            {{-- توزيع الصلاحيات على الأدوار --}}
            <a href="{{ route('permissions.roles') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('permissions.roles', 'permissions.roles.update') ? 'bg-blue-700 text-white' : 'hover:bg-slate-800' }}">
                <span>⚙️</span>
                <span>توزيع الصلاحيات على الأدوار</span>
            </a>
        @endif

        {{-- إدارة الأدوار: مدير النظام فقط --}}
        @if ($isSystemAdmin)
            <a href="{{ route('roles.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('roles.*') ? 'bg-blue-700 text-white' : 'hover:bg-slate-800' }}">
                <span>🛡️</span>
                <span>إدارة الأدوار</span>
            </a>
        @endif

        {{-- قسم إدارة المستخدمين --}}
        @if ($departmentName === 'قسم المستخدمين' || $isSystemAdmin)

            @if (
                $hasPermission('عرض المستخدمين') ||
                $hasPermission('إضافة مستخدم') ||
                $hasPermission('حذف مستخدم')
            )

                <div class="pt-5 pb-2 px-4">
                    <p class="text-xs font-bold text-slate-500">
                        إدارة المستخدمين
                    </p>
                </div>

                {{-- لوحة تحكم المستخدمين --}}
                @if ($hasPermission('عرض المستخدمين'))
                    <a href="{{ route('users.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                       {{ request()->routeIs('users.dashboard') ? 'bg-blue-700 text-white' : 'hover:bg-slate-800' }}">
                        <span>📊</span>
                        <span>لوحة تحكم المستخدمين</span>
                    </a>
                @endif

                {{-- عرض المستخدمين --}}
                @if ($hasPermission('عرض المستخدمين'))
                    <a href="{{ route('users.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                       {{ request()->routeIs('users.index', 'users.show', 'users.edit') ? 'bg-blue-700 text-white' : 'hover:bg-slate-800' }}">
                        <span>👥</span>
                        <span>عرض المستخدمين</span>
                    </a>
                @endif

                {{-- إضافة مستخدم --}}
                @if ($hasPermission('إضافة مستخدم'))
                    <a href="{{ route('users.create') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                       {{ request()->routeIs('users.create') ? 'bg-blue-700 text-white' : 'hover:bg-slate-800' }}">
                        <span>➕</span>
                        <span>إضافة مستخدم</span>
                    </a>
                @endif

                {{-- المستخدمون المحذوفون --}}
                @if ($hasPermission('حذف مستخدم'))
                    <a href="{{ route('users.trashed') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                       {{ request()->routeIs('users.trashed') ? 'bg-blue-700 text-white' : 'hover:bg-slate-800' }}">
                        <span>🗑️</span>
                        <span>المستخدمون المحذوفون</span>
                    </a>
                @endif

                {{-- سجل النشاطات --}}
                @if ($hasPermission('عرض المستخدمين'))
                    <a href="{{ route('activity_logs.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                       {{ request()->routeIs('activity_logs.*') ? 'bg-blue-700 text-white' : 'hover:bg-slate-800' }}">
                        <span>📋</span>
                        <span>سجل النشاطات</span>
                    </a>
                @endif

            @endif
        @endif

    </nav>

    <div class="px-6 py-5 mt-6 border-t border-slate-700">
        <p class="text-xs text-slate-500">
            AttendanceTrack
        </p>
        <p class="text-xs text-slate-500 mt-1">
            نظام إدارة الحضور الأكاديمي
        </p>
    </div>

</aside>
