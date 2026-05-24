<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingHistory extends Model
{
    protected $fillable = [
        'user_id','ebook_id','last_page',
        'progress_percent','last_read_at','total_read_seconds',
    ];

    protected $casts = ['last_read_at' => 'datetime'];

    public function user(): BelongsTo  { return $this->belongsTo(User::class); }
    public function ebook(): BelongsTo { return $this->belongsTo(Ebook::class); }

    /**
     * Update progress (upsert pattern)
     */
    public static function updateProgress(int $userId, int $ebookId, int $page, int $totalPages): self
    {
        $percent = $totalPages > 0 ? (int) round($page / $totalPages * 100) : 0;

        return static::updateOrCreate(
            ['user_id' => $userId, 'ebook_id' => $ebookId],
            ['last_page' => $page, 'progress_percent' => $percent, 'last_read_at' => now()]
        );
    }
}
