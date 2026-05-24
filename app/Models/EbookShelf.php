<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class EbookShelf extends Model
{
    protected $fillable = ['user_id','name','description','color','is_public'];
    protected $casts    = ['is_public' => 'boolean'];

    public function user(): BelongsTo      { return $this->belongsTo(User::class); }
    public function items(): HasMany       { return $this->hasMany(EbookShelfItem::class, 'shelf_id'); }
    public function ebooks(): BelongsToMany
    {
        return $this->belongsToMany(Ebook::class, 'ebook_shelf_items', 'shelf_id', 'ebook_id')
                    ->withPivot('added_at');
    }
}
