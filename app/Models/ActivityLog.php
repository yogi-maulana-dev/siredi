<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    public $updatedAt = false;

    protected $fillable = [
        'user_id','action','subject_type','subject_id',
        'description','ip_address','user_agent','properties',
    ];

    protected $casts = ['properties' => 'array'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    /**
     * Static helper: log an activity
     */
    public static function record(
        string  $action,
        ?string $description = null,
        mixed   $subject     = null,
        array   $properties  = []
    ): self {
        return static::create([
            'user_id'      => auth()->id(),
            'action'       => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'description'  => $description,
            'ip_address'   => request()->ip(),
            'user_agent'   => request()->userAgent(),
            'properties'   => $properties ?: null,
        ]);
    }

    public function scopeByAction($q, string $action) { return $q->where('action', $action); }
    public function scopeByUser($q, int $userId)       { return $q->where('user_id', $userId); }
    public function scopeRecent($q, int $days = 30)    { return $q->where('created_at', '>=', now()->subDays($days)); }
}
