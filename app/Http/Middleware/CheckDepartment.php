<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDepartment
{
    public function handle(Request $request, Closure $next, ...$departments): Response
    {
        // التأكد من تسجيل الدخول
        if (!auth()->check() || !$request->session()->has('user_id')) {
            return redirect()->route('login');
        }

        // السماح لمدير النظام بالدخول إلى جميع الأقسام
        if (session('role') === 'system_admin') {
            return $next($request);
        }

        // التحقق من القسم
        if (!in_array(session('department_name'), $departments, true)) {
            abort(403, 'ليس لديك صلاحية الدخول إلى هذا القسم');
        }

        return $next($request);
    }
}