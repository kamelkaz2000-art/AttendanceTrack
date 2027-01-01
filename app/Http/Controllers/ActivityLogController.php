<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{

public function index(Request $request)
{
    $query = ActivityLog::with('user')
        ->latest();

    // مدير النظام يشاهد جميع النشاطات
    if (session('role') !== 'system_admin') {

        // مدير القسم وموظف القسم يشاهدان نشاطات قسمهما فقط
        $departmentId = session('department_id');

        if (!$departmentId) {
            $query->whereRaw('1 = 0');
        } else {
            $query->whereHas('user', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
    }

    // التصفية حسب مستخدم محدد
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    // البحث
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('description', 'like', "%{$search}%")
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('full_name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
        });
    }

    // التصفية حسب نوع النشاط
    if ($request->filled('action')) {
        $query->where('action', $request->action);
    }

    // التصفية حسب تاريخ البداية
    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }

    // التصفية حسب تاريخ النهاية
    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }

    $activities = $query->paginate(10)
        ->withQueryString();

    return view('activity_logs.index', compact('activities'));
}

}