<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
            $roleName = \App\Models\Role::where('id', $this->input('role_id'))
                ->value('role_name');

            $birthDateRules = [
                'required',
                'date',
                'before_or_equal:' . now()->subYears(18)->toDateString(),
            ];

            if ($roleName === 'teacher') {
                $birthDateRules[] = 'after_or_equal:' . now()->subYears(60)->toDateString();
            }

        return [
            'full_name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
            'phone' => 'required|string|max:15',
            'role_id' => 'required|exists:roles,id',
            'department_id' => 'nullable|exists:departments,id',
            'photo' => 'nullable|image|max:2048',
            'birth_date' => $birthDateRules,
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'الاسم الكامل مطلوب',
            'full_name.string' => 'الاسم الكامل يجب أن يكون نصاً',
            'full_name.max' => 'الاسم الكامل يجب ألا يتجاوز 100 حرف',

            'username.required' => 'اسم المستخدم مطلوب',
            'username.string' => 'اسم المستخدم يجب أن يكون نصاً',
            'username.max' => 'اسم المستخدم يجب ألا يتجاوز 50 حرفاً',
            'username.unique' => 'اسم المستخدم مستخدم مسبقاً',

            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'email.max' => 'البريد الإلكتروني يجب ألا يتجاوز 100 حرف',
            'email.unique' => 'البريد الإلكتروني مستخدم مسبقاً',

            'password.required' => 'كلمة المرور مطلوبة',
            'password.string' => 'كلمة المرور يجب أن تكون نصاً',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'password.max' => 'كلمة المرور يجب ألا تتجاوز 255 حرفاً',
            'password.regex' => 'كلمة المرور يجب أن تحتوي على حرف إنجليزي واحد ورقم واحد على الأقل',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق لكلمة المرور',

            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.string' => 'رقم الهاتف يجب أن يكون نصاً',
            'phone.max' => 'رقم الهاتف يجب ألا يتجاوز 15 حرفاً',

            'role_id.required' => 'يجب اختيار الدور',
            'role_id.exists' => 'الدور المحدد غير موجود',

            'department_id.required' => 'يجب اختيار القسم',
            'department_id.exists' => 'القسم المحدد غير موجود',

            'photo.image' => 'يجب اختيار ملف صورة صحيح',
            'photo.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميغابايت',

            'birth_date.required' => 'تاريخ الميلاد مطلوب',
            'birth_date.date' => 'تاريخ الميلاد غير صحيح',
            'birth_date.before_or_equal' => 'يجب أن يكون عمر المستخدم 18 سنة على الأقل',
            'birth_date.after_or_equal' => 'يجب ألا يتجاوز عمر المدرّس 60 سنة',
            ];
    }
}