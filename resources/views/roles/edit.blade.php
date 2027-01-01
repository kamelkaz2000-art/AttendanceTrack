
@extends('layouts.app')

@section('title', 'تعديل الدور - AttendanceTrack')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">تعديل الدور</h1>
    <p class="text-gray-500 mt-2">
        يمكنك تعديل بيانات الدور المحدد.
    </p>
</div>

@if ($errors->any())
    <div class="mb-6 rounded-lg bg-red-100 text-red-800 px-4 py-3">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

    <form action="{{ route('roles.update', $role->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                اسم الدور
            </label>

            <input
                type="text"
                name="role_name"
                value="{{ old('role_name', $role->role_name) }}"
                required
                maxlength="50"
                @if (in_array($role->role_name, [
                    'system_admin',
                    'department_manager',
                    'department_employee',
                    'student',
                    'teacher'
                ], true))
                    readonly
                @endif
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >

            @if (in_array($role->role_name, [
                'system_admin',
                'department_manager',
                'department_employee',
                'student',
                'teacher'
            ], true))
                <p class="text-sm text-gray-500 mt-2">
                    لا يمكن تغيير اسم دور أساسي في النظام.
                </p>
            @endif
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                وصف الدور
            </label>

            <textarea
                name="description"
                rows="3"
                maxlength="255"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="أدخل وصف الدور"
            >{{ old('description', $role->description) }}</textarea>
        </div>

        <div class="flex justify-end gap-3">

            <a href="{{ route('roles.index') }}"
               class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium transition">
                إلغاء
            </a>

            <button
                type="submit"
                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition"
            >
                حفظ التعديلات
            </button>

        </div>

    </form>

</div>

@endsection
