
@extends('layouts.app')

@section('title', 'توزيع الصلاحيات على الأدوار - AttendanceTrack')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
        توزيع الصلاحيات على الأدوار
    </h1>

    <p class="text-gray-500 mt-2">
        يمكنك تحديد الصلاحيات الممنوحة لكل دور في النظام.
    </p>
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


<div class="space-y-6">

    @foreach ($roles as $role)

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">

                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        {{ $role->description ?? $role->role_name }}
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $role->role_name }}
                    </p>
                </div>

                @if ($role->role_name === 'system_admin')
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-medium">
                        جميع الصلاحيات - محمية
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm">
                        {{ $role->permissions->count() }} صلاحية حالياً
                    </span>
                @endif

            </div>


            @if ($role->role_name === 'system_admin')

                <div class="rounded-lg bg-blue-50 border border-blue-100 p-4 text-blue-800">
                    صلاحيات مدير النظام محمية ولا يمكن تعديلها من هذه الصفحة.
                </div>

            @else

                <form
                    action="{{ route('permissions.roles.update', $role->id) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">

                        @foreach ($availablePermissions as $permission)

                            <label class="flex items-center gap-3 rounded-lg border border-gray-200 p-3 hover:bg-gray-50 cursor-pointer">

                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission }}"
                                    class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    {{ $role->permissions->contains('permission_name', $permission) ? 'checked' : '' }}
                                >

                                <span class="text-sm text-gray-700">
                                    {{ $permission }}
                                </span>

                            </label>

                        @endforeach

                    </div>

                    <div class="flex justify-end mt-6">

                        <button
                            type="submit"
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition"
                        >
                            حفظ صلاحيات الدور
                        </button>

                    </div>

                </form>

            @endif

        </div>

    @endforeach

</div>

@endsection
