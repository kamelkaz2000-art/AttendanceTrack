
@extends('layouts.app')

@section('title', 'إضافة دور جديد - AttendanceTrack')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">إضافة دور جديد</h1>
    <p class="text-gray-500 mt-2">
        أدخل اسم الدور والوصف الخاص به.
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

    <form action="{{ route('roles.store') }}" method="POST">

        @csrf

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                اسم الدور
            </label>

            <input
                type="text"
                name="role_name"
                value="{{ old('role_name') }}"
                required
                maxlength="50"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="مثال: department_supervisor"
            >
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
            >{{ old('description') }}</textarea>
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
                حفظ الدور
            </button>

        </div>

    </form>

</div>

@endsection
