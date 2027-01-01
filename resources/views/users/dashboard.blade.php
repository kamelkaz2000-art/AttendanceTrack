
@extends('layouts.app')

@section('title', 'لوحة تحكم المستخدمين - AttendanceTrack')

@section('content')

    <!-- عنوان الصفحة -->
    <div class="mb-8">
        <p class="text-blue-600 font-bold text-sm mb-2">
            لوحة إدارة المستخدمين
        </p>

        <h2 class="text-3xl font-extrabold text-slate-800 mb-3">
            مرحباً، {{ Auth::user()->full_name }}
        </h2>

        <p class="text-slate-500">
            من هنا يمكنك متابعة إحصائيات المستخدمين وإدارة حساباتهم.
        </p>
    </div>

    <!-- إحصائيات المستخدمين -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">

        <!-- إجمالي المستخدمين -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-blue-100 text-blue-700 rounded-2xl flex items-center justify-center text-3xl mb-5">
                👥
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-3">
                إجمالي المستخدمين
            </h3>

            <p class="text-3xl font-extrabold text-blue-700">
                {{ $totalUsers }}
            </p>
        </div>

        <!-- المستخدمون النشطون -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-emerald-100 text-emerald-700 rounded-2xl flex items-center justify-center text-3xl mb-5">
                ✅
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-3">
                المستخدمون النشطون
            </h3>

            <p class="text-3xl font-extrabold text-emerald-700">
                {{ $activeUsers }}
            </p>
        </div>

        <!-- المستخدمون غير النشطين -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-red-100 text-red-700 rounded-2xl flex items-center justify-center text-3xl mb-5">
                ⛔
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-3">
                المستخدمون غير النشطين
            </h3>

            <p class="text-3xl font-extrabold text-red-700">
                {{ $inactiveUsers }}
            </p>
        </div>

        <!-- الأدوار -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-indigo-100 text-indigo-700 rounded-2xl flex items-center justify-center text-3xl mb-5">
                🛡️
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-3">
                إجمالي الأدوار
            </h3>

            <p class="text-3xl font-extrabold text-indigo-700">
                {{ $totalRoles }}
            </p>
        </div>

        <!-- الأقسام -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-orange-100 text-orange-700 rounded-2xl flex items-center justify-center text-3xl mb-5">
                🏢
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-3">
                إجمالي الأقسام
            </h3>

            <p class="text-3xl font-extrabold text-orange-700">
                {{ $totalDepartments }}
            </p>
        </div>

    </div>
    <!-- إحصائيات المستخدمين حسب القسم -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 mb-8">

        <div class="mb-6">
            <h3 class="text-xl font-extrabold text-slate-800 mb-2">
                عدد المستخدمين في كل قسم
            </h3>

            <p class="text-sm text-slate-500">
                إحصائيات توضح توزيع المستخدمين على الأقسام المختلفة.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right">

                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-sm">
                        <th class="px-5 py-4 rounded-r-xl">القسم</th>
                        <th class="px-5 py-4 rounded-l-xl text-center">عدد المستخدمين</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($departmentUsers as $department)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-5 py-4 font-bold text-slate-700">
                                {{ $department->department_name }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="inline-block bg-blue-50 text-blue-700 px-4 py-2 rounded-lg font-extrabold">
                                    {{ $department->total }}

                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="2" class="px-5 py-8 text-center text-slate-500">
                                لا يوجد مستخدمون مرتبطون بالأقسام حالياً.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>
    <!-- بطاقات إدارة المستخدمين -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        <!-- إدارة المستخدمين -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 hover:shadow-lg transition">

            <div class="w-14 h-14 bg-blue-100 text-blue-700 rounded-2xl flex items-center justify-center text-3xl mb-5">
                👥
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-3">
                إدارة المستخدمين
            </h3>

            <p class="text-slate-500 text-sm leading-7 mb-6">
                عرض المستخدمين وإضافة حسابات جديدة وتعديل بياناتهم.
            </p>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('users.index') }}"
                   class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-3 rounded-xl text-sm font-bold transition">
                    عرض المستخدمين
                </a>

                <a href="{{ route('users.create') }}"
                   class="bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-3 rounded-xl text-sm font-bold transition">
                    إضافة مستخدم
                </a>
            </div>
        </div>

        <!-- الحساب والصلاحيات -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 hover:shadow-lg transition">

            <div class="w-14 h-14 bg-emerald-100 text-emerald-700 rounded-2xl flex items-center justify-center text-3xl mb-5">
                🛡️
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-3">
                الحساب والصلاحيات
            </h3>

            <p class="text-slate-500 text-sm leading-7 mb-6">
                أنت مسجل الدخول بصفتك
                {{
                    session('role') === 'system_admin'
                        ? 'مدير النظام'
                        : (session('role') === 'department_manager' ? 'مدير' : 'موظف')
                }}
                قسم المستخدمين.
            </p>

            <span class="inline-block bg-emerald-50 text-emerald-700 px-4 py-2 rounded-lg text-sm font-bold">
                الحساب نشط
            </span>
        </div>

    </div>

@endsection
