@php
    $userPermissions = auth()->user()->role?->permissions
        ->pluck('permission_name')
        ->toArray() ?? [];

    $canAdd = in_array('إضافة مستخدم', $userPermissions);
    $canViewDetails = in_array('عرض تفاصيل المستخدم', $userPermissions);
    $canEdit = in_array('تعديل مستخدم', $userPermissions);
    $canDelete = in_array('حذف مستخدم', $userPermissions);
    $canChangeStatus = in_array('تغيير حالة مستخدم', $userPermissions);
@endphp

<!-- جدول المستخدمين -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

    <!-- رأس الجدول -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-6 border-b border-slate-100">

        <div>
            <h3 class="text-lg font-extrabold text-slate-800">
                قائمة المستخدمين
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                جميع المستخدمين المسجلين في القسم.
            </p>
        </div>

        <span class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm font-bold">
            عدد السجلات: {{ $users->total() }}
        </span>

    </div>

    <!-- البحث المتعدد -->
    <div class="p-6 border-b border-slate-100">

        <form action="{{ route('users.index') }}"
              method="GET"
              id="users-search-form"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="الاسم أو اسم المستخدم"
                   class="border border-slate-300 rounded-xl px-4 py-3 text-sm">

            <select name="department"
                    class="border border-slate-300 rounded-xl px-4 py-3 text-sm">

                <option value="">كل الأقسام</option>

                @foreach ($departments as $department)
                    <option value="{{ $department->id }}"
                        {{ request('department') == $department->id ? 'selected' : '' }}>
                        {{ $department->department_name }}
                    </option>
                @endforeach

            </select>

            <select name="role"
                    class="border border-slate-300 rounded-xl px-4 py-3 text-sm">

                <option value="">كل الأدوار</option>

                @foreach ($roles as $role)
                    <option value="{{ $role->id }}"
                        {{ request('role') == $role->id ? 'selected' : '' }}>
                        {{ $role->description }}
                    </option>
                @endforeach

            </select>

            <select name="status"
                    class="border border-slate-300 rounded-xl px-4 py-3 text-sm">

                <option value="">كل الحالات</option>

                <option value="active"
                    {{ request('status') == 'active' ? 'selected' : '' }}>
                    نشط
                </option>

                <option value="inactive"
                    {{ request('status') == 'inactive' ? 'selected' : '' }}>
                    غير نشط
                </option>

            </select>

            <div class="flex gap-2">

                <button type="submit"
                        class="flex-1 bg-blue-700 hover:bg-blue-800 text-white px-4 py-3 rounded-xl text-sm font-bold">
                    بحث
                </button>

                <a href="{{ route('users.index') }}"
                   id="users-reset-button"
                   class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-3 rounded-xl text-sm font-bold text-center">
                    مسح
                </a>

            </div>

        </form>

    </div>

    <!-- الجدول -->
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
                    <th class="px-5 py-4 font-bold">الحالة</th>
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

                        <!-- حالة الحساب -->
                        <td class="px-5 py-4">

                            @if ($user->status === 'active')

                                <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 px-3 py-1.5 rounded-full text-xs font-bold">
                                    <span>●</span>
                                    نشط
                                </span>

                            @else

                                <span class="inline-flex items-center gap-1 bg-red-50 text-red-700 px-3 py-1.5 rounded-full text-xs font-bold">
                                    <span>●</span>
                                    غير نشط
                                </span>

                            @endif

                        </td>

                        <!-- الإجراءات -->
                        <td class="px-5 py-4">

                            <div class="flex items-center justify-center gap-2">

                                <!-- التفاصيل -->
                                @if ($canViewDetails)
                                    <a href="{{ route('users.show', $user->id) }}"
                                       class="bg-blue-50 hover:bg-blue-100 text-blue-700 px-3 py-2 rounded-lg text-xs font-bold transition">
                                        التفاصيل
                                    </a>
                                @endif

                                <!-- تعديل -->
                                @if ($canEdit)
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="bg-amber-50 hover:bg-amber-100 text-amber-700 px-3 py-2 rounded-lg text-xs font-bold transition">
                                        تعديل
                                    </a>
                                @endif

                                <!-- حذف -->
                                @if ($canDelete)

                                    <form action="{{ route('users.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-50 hover:bg-red-100 text-red-700 px-3 py-2 rounded-lg text-xs font-bold transition">
                                            حذف
                                        </button>

                                    </form>

                                @endif

                                <!-- تغيير الحالة -->
                                @if ($canChangeStatus)

                                    <form action="{{ route('users.toggleStatus', $user->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="{{ $user->status === 'active' ? 'bg-orange-50 hover:bg-orange-100 text-orange-700' : 'bg-green-50 hover:bg-green-100 text-green-700' }} px-3 py-2 rounded-lg text-xs font-bold transition">

                                            {{ $user->status === 'active' ? 'تعطيل' : 'تفعيل' }}

                                        </button>

                                    </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">

                            <div class="text-4xl mb-3">👥</div>

                            <h3 class="text-lg font-bold text-slate-700 mb-2">

                                @if (request('search') || request('department') || request('role') || request('status'))
                                    لا توجد نتائج مطابقة للبحث
                                @else
                                    لا يوجد مستخدمون حالياً
                                @endif

                            </h3>

                            <p class="text-sm text-slate-400">

                                @if (request('search') || request('department') || request('role') || request('status'))
                                    جرّب تغيير خيارات البحث أو الفلاتر.
                                @else
                                    يمكنك إضافة مستخدم جديد من خلال الزر الموجود أعلى الصفحة.
                                @endif

                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">

        <div class="mb-4 text-xs text-slate-500">

            @if ($users->total() > 0)

                عرض {{ $users->firstItem() }} إلى {{ $users->lastItem() }}
                من أصل {{ $users->total() }} مستخدم.

            @else

                لا توجد سجلات لعرضها.

            @endif

        </div>

        {{ $users->links() }}

    </div>

</div>
