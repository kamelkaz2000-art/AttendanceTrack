
@extends('layouts.app')

@section('title', 'لوحة مدير النظام - AttendanceTrack')

@section('content')

    <!-- الترحيب -->
    <div class="mb-8">
        <p class="text-blue-600 font-bold text-sm mb-2">
            لوحة التحكم الرئيسية
        </p>

        <h2 class="text-3xl font-extrabold text-slate-800 mb-3">
            أهلاً وسهلاً، {{ Auth::user()->full_name }}
        </h2>

        <p class="text-slate-500">
            مرحباً بك في لوحة إدارة نظام AttendanceTrack، يمكنك من هنا إدارة المستخدمين والأدوار والصلاحيات ومتابعة نشاطات النظام.
        </p>
    </div>

    <!-- بطاقات لوحة التحكم -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

        <!-- إدارة المستخدمين -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md transition">
            <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-blue-100 text-3xl mb-5">
                👥
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-2">
                إدارة المستخدمين
            </h3>

            <p class="text-sm text-slate-500 leading-7 mb-6">
                عرض حسابات المستخدمين وإضافة مستخدمين جدد وتعديل بياناتهم ومتابعة حالة الحسابات.
            </p>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('users.index') }}"
                   class="inline-block bg-blue-700 hover:bg-blue-800 text-white px-4 py-3 rounded-xl text-sm font-bold transition">
                    عرض المستخدمين
                </a>

                <a href="{{ route('users.create') }}"
                   class="inline-block bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-3 rounded-xl text-sm font-bold transition">
                    إضافة مستخدم
                </a>
            </div>
        </div>

        <!-- إدارة الأدوار -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md transition">
            <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-purple-100 text-3xl mb-5">
                🛡️
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-2">
                إدارة الأدوار
            </h3>

            <p class="text-sm text-slate-500 leading-7 mb-6">
                إنشاء أدوار جديدة وتعديل الأدوار الموجودة وإدارة الأدوار المستخدمة في النظام.
            </p>

            <a href="{{ route('roles.index') }}"
               class="inline-block bg-blue-700 hover:bg-blue-800 text-white px-4 py-3 rounded-xl text-sm font-bold transition">
                إدارة الأدوار
            </a>
        </div>

        <!-- إدارة الصلاحيات -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md transition">
            <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-amber-100 text-3xl mb-5">
                🔐
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-2">
                إدارة الصلاحيات
            </h3>

            <p class="text-sm text-slate-500 leading-7 mb-6">
                إضافة صلاحيات جديدة وتعديل الصلاحيات المخصصة ومراجعة الصلاحيات الأساسية.
            </p>

            <a href="{{ route('permissions.index') }}"
               class="inline-block bg-blue-700 hover:bg-blue-800 text-white px-4 py-3 rounded-xl text-sm font-bold transition">
                إدارة الصلاحيات
            </a>
        </div>

        <!-- توزيع الصلاحيات -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md transition">
            <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-emerald-100 text-3xl mb-5">
                ⚙️
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-2">
                توزيع الصلاحيات
            </h3>

            <p class="text-sm text-slate-500 leading-7 mb-6">
                تحديد الصلاحيات الممنوحة لكل دور والتحكم بالعمليات التي يمكن لكل دور تنفيذها.
            </p>

            <a href="{{ route('permissions.roles') }}"
               class="inline-block bg-blue-700 hover:bg-blue-800 text-white px-4 py-3 rounded-xl text-sm font-bold transition">
                توزيع الصلاحيات على الأدوار
            </a>
        </div>

        <!-- سجل النشاطات -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md transition">
            <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-indigo-100 text-3xl mb-5">
                📋
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-2">
                سجل نشاطات النظام
            </h3>

            <p class="text-sm text-slate-500 leading-7 mb-6">
                متابعة نشاطات المستخدمين والعمليات التي تمت داخل النظام والبحث في سجل النشاطات.
            </p>

            <a href="{{ route('activity_logs.index') }}"
               class="inline-block bg-blue-700 hover:bg-blue-800 text-white px-4 py-3 rounded-xl text-sm font-bold transition">
                عرض سجل النشاطات
            </a>
        </div>

        <!-- معلومات الحساب -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md transition">
            <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-slate-100 text-3xl mb-5">
                👤
            </div>

            <h3 class="text-xl font-extrabold text-slate-800 mb-2">
                حساب مدير النظام
            </h3>

            <p class="text-sm text-slate-500 leading-7 mb-6">
                أنت مسجل الدخول بصفتك مدير النظام، وتملك صلاحيات إدارة النظام والأدوار والصلاحيات.
            </p>

            <span class="inline-block bg-green-50 text-green-700 px-4 py-2 rounded-lg text-sm font-bold">
                الحساب نشط
            </span>
        </div>

    </div>

@endsection
