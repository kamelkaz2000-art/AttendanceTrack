<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Permission;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!auth()->check() || !$request->session()->has('user_id')) {
            return redirect()->route('login');
        }

        // مدير النظام يمتلك جميع الصلاحيات
        if (session('role') === 'system_admin') {
            return $next($request);
        }

        $user = auth()->user();

        if (!$user || !$user->role_id) {
            abort(403, 'ليس لديك صلاحية تنفيذ هذه العملية');
        }

        $hasPermission = Permission::where('role_id', $user->role_id)
            ->where('permission_name', $permission)
            ->exists();

        if (!$hasPermission) {
            abort(403, 'ليس لديك صلاحية تنفيذ هذه العملية');
        }

        return $next($request);
    }
}