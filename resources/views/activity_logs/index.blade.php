
@extends('layouts.app')

@section('title', 'سجل النشاطات - AttendanceTrack')

@section('content')

    <div class="mb-8">
        <p class="text-blue-600 font-bold text-sm mb-2">
            إدارة المستخدمين
        </p>

        <h2 class="text-3xl font-extrabold text-slate-800">
            سجل النشاطات
        </h2>

        <p class="text-slate-500 mt-2">
            متابعة ومراجعة العمليات التي ينفذها مستخدمو النظام.
        </p>
    </div>

    {{-- إحصائيات بسيطة --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 font-medium">
                    عدد النشاطات المعروضة
                </p>

                <h3 class="text-3xl font-extrabold text-slate-800 mt-2">
                    {{ $activities->total() }}
                </h3>
            </div>

            <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center">
                <span class="text-2xl">📋</span>
            </div>
        </div>
    </div>

    {{-- البحث والتصفية --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">

        <div class="mb-5">
            <h3 class="text-lg font-bold text-slate-800">
                البحث والتصفية
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                ابحث عن نشاط محدد أو قم بتصفية النتائج.
            </p>
        </div>

        <form action="{{ route('activity_logs.index') }}" method="GET">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- البحث --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        البحث
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="اسم المستخدم أو الوصف..."
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                    >
                </div>

                {{-- نوع النشاط --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        نوع النشاط
                    </label>

                    <select
                        name="action"
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">جميع النشاطات</option>
                        <option value="user_created" @selected(request('action') === 'user_created')>
                            إضافة مستخدم
                        </option>
                        <option value="user_updated" @selected(request('action') === 'user_updated')>
                            تعديل مستخدم
                        </option>
                        <option value="user_deleted" @selected(request('action') === 'user_deleted')>
                            حذف مؤقت
                        </option>
                        <option value="user_restored" @selected(request('action') === 'user_restored')>
                            استعادة مستخدم
                        </option>
                        <option value="user_force_deleted" @selected(request('action') === 'user_force_deleted')>
                            حذف نهائي
                        </option>
                        <option value="user_status_changed" @selected(request('action') === 'user_status_changed')>
                            تغيير حالة الحساب
                        </option>
                    </select>
                </div>

                {{-- من تاريخ --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        من تاريخ
                    </label>

                    <input
                        type="date"
                        name="from_date"
                        value="{{ request('from_date') }}"
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                    >
                </div>

                {{-- إلى تاريخ --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        إلى تاريخ
                    </label>

                    <input
                        type="date"
                        name="to_date"
                        value="{{ request('to_date') }}"
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                    >
                </div>

            </div>

            {{-- الأزرار --}}
            <div class="flex flex-wrap gap-3 mt-5">

                <button
                    type="submit"
                    class="px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold transition"
                >
                    🔍 بحث وتصفية
                </button>

                <a
                    href="{{ route('activity_logs.index') }}"
                    class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition"
                >
                    إعادة تعيين
                </a>

            </div>

        </form>

    </div>

    {{-- جدول النشاطات --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-800">
                جميع النشاطات
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                أحدث العمليات المسجلة في النظام.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-right">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-bold">#</th>
                        <th class="px-6 py-4 font-bold">منفذ النشاط</th>
                        <th class="px-6 py-4 font-bold">نوع النشاط</th>
                        <th class="px-6 py-4 font-bold">الوصف</th>
                        <th class="px-6 py-4 font-bold">العنصر المستهدف</th>
                        <th class="px-6 py-4 font-bold">التاريخ والوقت</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($activities as $activity)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $activity->id }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($activity->user)
                                    <div class="font-bold text-slate-800">
                                        {{ $activity->user->full_name }}
                                    </div>

                                    <div class="text-xs text-slate-400 mt-1">
                                        {{ $activity->user->username }}
                                    </div>
                                @else
                                    <span class="text-slate-400">
                                        مستخدم غير متاح
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $actions = [
                                        'user_created' => 'إضافة مستخدم',
                                        'user_updated' => 'تعديل مستخدم',
                                        'user_deleted' => 'حذف مؤقت',
                                        'user_restored' => 'استعادة مستخدم',
                                        'user_force_deleted' => 'حذف نهائي',
                                        'user_status_changed' => 'تغيير حالة الحساب',
                                    ];

                                    $actionColors = [
                                        'user_created' => 'bg-green-100 text-green-700',
                                        'user_updated' => 'bg-blue-100 text-blue-700',
                                        'user_deleted' => 'bg-orange-100 text-orange-700',
                                        'user_restored' => 'bg-purple-100 text-purple-700',
                                        'user_force_deleted' => 'bg-red-100 text-red-700',
                                        'user_status_changed' => 'bg-yellow-100 text-yellow-700',
                                    ];
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    {{ $actionColors[$activity->action] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $actions[$activity->action] ?? $activity->action }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-slate-600 min-w-56">
                                {{ $activity->description }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                @if ($activity->subject_type === \App\Models\User::class)
                                    مستخدم رقم {{ $activity->subject_id }}
                                @elseif ($activity->subject_type)
                                    {{ class_basename($activity->subject_type) }}
                                    #{{ $activity->subject_id }}
                                @else
                                    غير محدد
                                @endif
                            </td>

                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                {{ $activity->created_at->format('Y-m-d') }}

                                <div class="text-xs text-slate-400 mt-1">
                                    {{ $activity->created_at->format('h:i A') }}
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-4xl mb-3">📭</div>

                                <p class="font-bold text-slate-700">
                                    لا توجد نشاطات مسجلة
                                </p>

                                <p class="text-sm text-slate-400 mt-2">
                                    ستظهر العمليات هنا عند تنفيذها.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="p-5 border-t border-slate-100">
            {{ $activities->links() }}
        </div>

    </div>

@endsection
