<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function showLogin()
    {
        return view('auth.login');
    }

    // تسجيل الدخول
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (!Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'status' => 'active',
        ])) {
            return back()
                ->with('error', 'اسم المستخدم أو كلمة المرور غير صحيحة أو الحساب غير نشط')
                ->onlyInput('username');
        }

        // تجديد الجلسة بعد تسجيل الدخول
        $request->session()->regenerate();

        $user = Auth::user();
        $userRole = $user->role?->role_name;

        // تخزين معلومات المستخدم في Session
        $request->session()->put([
            'user_id' => $user->id,
            'username' => $user->username,
            'role' => $userRole,
            'department_id' => $user->department_id,
            'department_name' => $user->department?->department_name,
        ]);

        if ($userRole === 'system_admin') {
            return redirect()->route('dashboard');
        }

        if (
            in_array($userRole, ['department_manager', 'department_employee']) &&
            $user->department?->department_name === 'قسم المستخدمين'
        ) {
            return redirect()->route('users.dashboard');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('error', 'لا توجد صفحة مفعّلة لهذا القسم حالياً');
    }

    // تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::logout();

        // إنهاء الجلسة وحذف بياناتها
        $request->session()->invalidate();

        // إنشاء رمز حماية جديد
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
