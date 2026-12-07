<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => 'required|string',
            'password' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'يرجى إدخال اسم المستخدم',
            'username.string' => 'اسم المستخدم يجب أن يكون نصاً',
            'password.required' => 'يرجى إدخال كلمة المرور',
            'password.string' => 'كلمة المرور يجب أن تكون نصاً',
        ];
    }
}
