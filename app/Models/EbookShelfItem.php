<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EbookShelfItem extends Model
{
    public $timestamps  = false;
    protected $fillable = ['shelf_id', 'ebook_id', 'added_at'];
    protected $casts    = ['added_at' => 'datetime'];

    public function shelf(): BelongsTo { return $this->belongsTo(EbookShelf::class, 'shelf_id'); }
    public function ebook(): BelongsTo { return $this->belongsTo(Ebook::class); }
}
