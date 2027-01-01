<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'description',
        'subject_id',
        'subject_type',
        'ip_address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        string $action,
        string $description,
        ?int $subjectId = null,
        ?string $subjectType = null
    ): void {
        self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'subject_id' => $subjectId,
            'subject_type' => $subjectType,
            'ip_address' => request()->ip(),
        ]);
    }
}
