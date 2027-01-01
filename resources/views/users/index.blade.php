
@extends('layouts.app')

@section('title', 'إدارة المستخدمين - AttendanceTrack')

@section('content')

@php
    $canAddUser = auth()->user()->role?->permissions
        ->contains('permission_name', 'إضافة مستخدم') ?? false;
@endphp

    <!-- عنوان الصفحة -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <p class="text-blue-600 font-bold text-sm mb-2">
                إدارة النظام
            </p>

            <h2 class="text-3xl font-extrabold text-slate-800">
                إدارة المستخدمين
            </h2>

            <p class="text-slate-500 mt-2">
                عرض وإدارة حسابات المستخدمين وبياناتهم وصلاحياتهم.
            </p>
        </div>

        @if ($canAddUser)
    <a href="{{ route('users.create') }}"
       class="inline-flex items-center justify-center gap-2 bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-xl font-bold text-sm transition shadow-lg shadow-blue-100">
        <span>＋</span>
        إضافة مستخدم جديد
    </a>
@endif

    </div>

    <!-- رسائل النجاح -->
    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-xl p-4">
            <span class="text-xl">✓</span>
            <p class="font-semibold text-sm">
                {{ session('success') }}
            </p>
        </div>
    @endif

    <!-- رسائل الأخطاء -->
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
            <p class="font-bold mb-2">يرجى تصحيح الأخطاء التالية:</p>

            @foreach ($errors->all() as $error)
                <p class="text-sm mb-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="relative">

    <!-- مؤشر التحميل -->
    <div id="users-loading"
         class="hidden absolute inset-0 z-10 bg-white/70 flex items-center justify-center rounded-2xl">

        <div class="flex flex-col items-center gap-3">
            <div class="w-10 h-10 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>

            <p class="text-blue-700 font-bold text-sm">
                جاري تحميل البيانات...
            </p>
        </div>

    </div>

    <!-- رسالة الخطأ -->
    <div id="users-ajax-error"
         class="hidden mb-4 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
        حدث خطأ أثناء تحميل المستخدمين. يرجى المحاولة مرة أخرى.
    </div>

    <!-- محتوى المستخدمين -->
    <div id="users-content">
        @include('users.partials.table')
    </div>

</div>

@endsection
