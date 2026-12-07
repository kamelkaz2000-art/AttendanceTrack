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
        return [
            'full_name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6|max:255',
            'phone' => 'required|string|max:15',
            'role_id' => 'required|exists:roles,id',
            'department_id' => 'nullable|exists:departments,id',
            'photo' => 'nullable|image|max:2048',
            'birth_date' => [
                'required',
                'date',
                'before_or_equal:' . now()->subYears(18)->toDateString(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'الاسم الكامل مطلوب',
            'username.required' => 'اسم المستخدم مطلوب',
            'username.unique' => 'اسم المستخدم مستخدم مسبقاً',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'email.unique' => 'البريد الإلكتروني مستخدم مسبقاً',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
            'phone.required' => 'رقم الهاتف مطلوب',
            'role_id.required' => 'يجب اختيار الدور',
            'role_id.exists' => 'الدور المحدد غير موجود',
            'department_id.required' => 'يجب اختيار القسم',
            'department_id.exists' => 'القسم المحدد غير موجود',
            'photo.image' => 'يجب اختيار ملف صورة صحيح',
            'photo.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميغابايت',
            'birth_date.required' => 'تاريخ الميلاد مطلوب',
            'birth_date.before_or_equal' => 'يجب أن يكون عمر المستخدم 18 سنة على الأقل',
        ];
    }
}