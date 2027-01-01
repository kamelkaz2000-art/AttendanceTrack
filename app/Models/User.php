<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable,SoftDeletes;

    /*
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    */
    protected $fillable = [
        'full_name',
        'username',
        'email',
        'password',
        'phone',
        'role_id',
        'department_id',
        'photo',
        'birth_date',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    public function sections()
    {
        return $this->hasMany(Section::class, 'instructor_id');
    }

    public function lectures()
    {
        return $this->hasMany(Lecture::class, 'instructor_id');
    }

    public function student()
{
    return $this->hasOne(Student::class);
}

    // النشاطات التي نفّذها المستخدم
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    // البحث عن المستخدم بالاسم أو اسم المستخدم

    public function scopeSearch($query, $search, $department, $role, $status)
    {
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', '%' . $search . '%')
                ->orWhere('username', 'like', '%' . $search . '%');
            });
        }

        if ($department) {
            $query->where('department_id', $department);
        }

        if ($role) {
            $query->where('role_id', $role);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query;
    }




    protected static function booted()
    {
        // تسجيل عملية إنشاء مستخدم جديد
        static::created(function ($user) {
            Log::info("تم إضافة مستخدم جديد: {$user->full_name} - " . now());
        });

        // تسجيل عملية تعديل بيانات مستخدم
        static::updated(function ($user) {
            Log::info("تم تعديل بيانات المستخدم: {$user->full_name} - " . now());
        });
    }

}