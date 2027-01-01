
@extends('layouts.app')

@section('title', 'إدارة الأدوار - AttendanceTrack')

@section('content')

<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">إدارة الأدوار</h1>
        <p class="text-gray-500 mt-2">
            يمكنك عرض وإضافة وتعديل وحذف أدوار النظام.
        </p>
    </div>

    <a href="{{ route('roles.create') }}"
       class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition text-center">
        إضافة دور جديد
    </a>

</div>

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

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-right">

            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-sm font-bold text-gray-700">#</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-700">اسم الدور</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-700">الوصف</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-700">عدد المستخدمين</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-700">عدد الصلاحيات</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-700">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($roles as $role)

                    <tr class="hover:bg-gray-50">

                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $role->id }}
                        </td>

                        <td class="px-6 py-4 text-sm font-medium text-gray-800">
                            {{ $role->role_name }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $role->description ?? 'لا يوجد وصف' }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $role->users_count }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $role->permissions_count }}
                        </td>

                        <td class="px-6 py-4">

                            <div class="flex items-center gap-3">

                                <a href="{{ route('roles.edit', $role->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                    تعديل
                                </a>

                                @php
                                    $basicRoles = [
                                        'system_admin',
                                        'department_manager',
                                        'department_employee',
                                        'student',
                                        'teacher',
                                    ];
                                @endphp

                                @if (!in_array($role->role_name, $basicRoles, true))

                                    <form action="{{ route('roles.destroy', $role->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا الدور؟')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-medium text-sm">
                                            حذف
                                        </button>

                                    </form>

                                @else

                                    <span class="text-gray-400 text-sm">
                                        دور أساسي
                                    </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            لا توجد أدوار حالياً.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
