
@extends('layouts.app')

@section('title', 'إضافة صلاحية - AttendanceTrack')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
        إضافة صلاحية جديدة
    </h1>

    <p class="text-gray-500 mt-2">
        أدخل اسم الصلاحية واختر الدور الذي ستُمنح له.
    </p>
</div>


{{-- رسائل الأخطاء --}}
@if ($errors->any())
    <div class="mb-6 rounded-lg bg-red-100 text-red-800 px-4 py-3">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif


<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-2xl">

    <form action="{{ route('permissions.store') }}" method="POST">

        @csrf

        {{-- اسم الصلاحية --}}
        <div class="mb-6">

            <label for="permission_name" class="block text-sm font-semibold text-gray-700 mb-2">
                اسم الصلاحية
            </label>

            <input
                type="text"
                id="permission_name"
                name="permission_name"
                value="{{ old('permission_name') }}"
                maxlength="100"
                required
                placeholder="مثال: عرض المستخدمين"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
            >

            @error('permission_name')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror

        </div>


        {{-- اختيار الدور --}}
        <div class="mb-6">

            <label for="role_id" class="block text-sm font-semibold text-gray-700 mb-2">
                الدور
            </label>

            <select
                id="role_id"
                name="role_id"
                required
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
            >

                <option value="">-- اختر الدور --</option>

                @foreach ($roles as $role)

                    <option
                        value="{{ $role->id }}"
                        {{ old('role_id') == $role->id ? 'selected' : '' }}
                    >
                        {{ $role->description ?? $role->role_name }}
                    </option>

                @endforeach

            </select>

            @error('role_id')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror

        </div>


        {{-- الأزرار --}}
        <div class="flex items-center justify-end gap-3">

            <a
                href="{{ route('permissions.index') }}"
                class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition"
            >
                إلغاء
            </a>

            <button
                type="submit"
                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition"
            >
                حفظ الصلاحية
            </button>

        </div>

    </form>

</div>

@endsection
