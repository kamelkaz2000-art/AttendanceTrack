
@extends('layouts.app')

@section('title', 'المستخدمون المحذوفون - AttendanceTrack')

@section('content')

    <!-- عنوان الصفحة -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <p class="text-red-600 font-bold text-sm mb-2">
                إدارة النظام
            </p>

            <h2 class="text-3xl font-extrabold text-slate-800">
                المستخدمون المحذوفون
            </h2>

            <p class="text-slate-500 mt-2">
                عرض المستخدمين المحذوفين مؤقتاً وإمكانية استعادتهم أو حذفهم نهائياً.
            </p>
        </div>

        <a href="{{ route('users.index') }}"
           class="inline-flex items-center justify-center gap-2 bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-xl font-bold text-sm transition">
            العودة إلى المستخدمين
        </a>

    </div>

    <!-- رسائل النجاح -->
    @if (session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 rounded-xl p-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- جدول المحذوفات -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="flex items-center justify-between p-6 border-b border-slate-100">

            <div>
                <h3 class="text-lg font-extrabold text-slate-800">
                    قائمة المستخدمين المحذوفين
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    يمكنك استعادة المستخدم أو حذفه نهائياً.
                </p>
            </div>

            <span class="bg-red-50 text-red-700 px-4 py-2 rounded-lg text-sm font-bold">
                عدد السجلات: {{ $users->total() }}
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-right whitespace-nowrap">

                <thead class="bg-slate-50 text-slate-600 text-sm">
                    <tr>
                        <th class="px-5 py-4 font-bold">الرقم</th>
                        <th class="px-5 py-4 font-bold">الاسم الكامل</th>
                        <th class="px-5 py-4 font-bold">اسم المستخدم</th>
                        <th class="px-5 py-4 font-bold">البريد الإلكتروني</th>
                        <th class="px-5 py-4 font-bold">الدور</th>
                        <th class="px-5 py-4 font-bold">القسم</th>
                        <th class="px-5 py-4 font-bold">تاريخ الحذف</th>
                        <th class="px-5 py-4 font-bold text-center">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm">

                    @forelse ($users as $user)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-5 py-4 text-slate-500 font-semibold">
                                {{ $user->id }}
                            </td>

                            <td class="px-5 py-4 font-bold text-slate-800">
                                {{ $user->full_name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $user->username }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $user->email }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $user->role?->description ?? 'غير محدد' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $user->department?->department_name ?? 'غير محدد' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $user->deleted_at?->format('Y-m-d H:i') }}
                            </td>

                            <td class="px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <!-- استعادة المستخدم -->
                                    <form action="{{ route('users.restore', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('هل أنت متأكد من استعادة هذا المستخدم؟')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="bg-green-50 hover:bg-green-100 text-green-700 px-3 py-2 rounded-lg text-xs font-bold transition">
                                            استعادة
                                        </button>

                                    </form>

                                    <!-- حذف المستخدم نهائياً -->
                                    <form action="{{ route('users.forceDelete', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('تحذير: هل أنت متأكد من حذف هذا المستخدم نهائياً؟ لا يمكن التراجع عن هذا الإجراء!')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-50 hover:bg-red-100 text-red-700 px-3 py-2 rounded-lg text-xs font-bold transition">
                                            حذف نهائي
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">

                                <div class="text-4xl mb-3">🗑️</div>

                                <h3 class="text-lg font-bold text-slate-700 mb-2">
                                    لا يوجد مستخدمون محذوفون
                                </h3>

                                <p class="text-sm text-slate-400">
                                    ستظهر هنا حسابات المستخدمين التي يتم حذفها مؤقتاً.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">

            {{ $users->links() }}

        </div>

    </div>

@endsection
