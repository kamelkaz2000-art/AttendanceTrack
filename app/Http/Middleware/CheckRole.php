<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // التأكد من تسجيل الدخول
        if (!auth()->check() || !$request->session()->has('user_id')) {
            return redirect()->route('login');
        }

        // التحقق من الصلاحية
        if (!in_array(session('role'), $roles, true)) {
            abort(403, 'ليس لديك صلاحية الدخول');
        }

        return $next($request);
    }
}
