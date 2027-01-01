
@extends('layouts.app')

@section('title', 'إدارة الصلاحيات - AttendanceTrack')

@section('content')

@php
    $basicPermissions = [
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
@endphp

<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            إدارة الصلاحيات
        </h1>

        <p class="text-gray-500 mt-2">
            يمكنك إضافة وتعديل وحذف الصلاحيات المخصصة وربطها بالأدوار.
        </p>
    </div>

    <a
        href="{{ route('permissions.create') }}"
        class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition"
    >
        + إضافة صلاحية جديدة
    </a>

</div>

{{-- رسائل النجاح والخطأ --}}
@if (session('success'))
    <div class="mb-6 rounded-lg bg-green-100 text-green-800 px-4 py-3">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-6 rounded-lg bg-red-100 text-red-800 px-4 py-3">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-lg bg-red-100 text-red-800 px-4 py-3">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- جدول الصلاحيات --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

    <div class="p-5 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-800">
            قائمة الصلاحيات
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            عدد الصلاحيات: {{ $permissions->count() }}
        </p>
    </div>

    @if ($permissions->count() > 0)

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-right">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">#</th>
                        <th class="px-5 py-4 font-semibold">اسم الصلاحية</th>
                        <th class="px-5 py-4 font-semibold">الدور</th>
                        <th class="px-5 py-4 font-semibold text-center">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach ($permissions as $permission)

                        @php
                            $isBasicPermission = in_array(
                                $permission->permission_name,
                                $basicPermissions,
                                true
                            );
                        @endphp

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-800">
                                    {{ $permission->permission_name }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">
                                    {{ $permission->role->description ?? $permission->role->role_name ?? 'غير محدد' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <a
                                        href="{{ route('permissions.edit', $permission->id) }}"
                                        class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-700 transition"
                                    >
                                        تعديل
                                    </a>

                                    @if ($isBasicPermission)

                                        <span class="text-gray-400 text-sm">
                                            صلاحية أساسية
                                        </span>

                                    @else

                                        <form
                                            action="{{ route('permissions.destroy', $permission->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('هل أنت متأكد من حذف هذه الصلاحية؟');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 transition"
                                            >
                                                حذف
                                            </button>
                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="p-10 text-center">

            <p class="text-gray-500">
                لا توجد صلاحيات مضافة حالياً.
            </p>

            <a
                href="{{ route('permissions.create') }}"
                class="inline-block mt-4 text-blue-600 hover:text-blue-800 font-medium"
            >
                إضافة أول صلاحية
            </a>

        </div>

    @endif

</div>

@endsection

