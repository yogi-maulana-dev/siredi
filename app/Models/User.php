<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Ebook;
use App\Models\EbookLoan;
use App\Models\EbookFavorite;
use App\Models\ReadingHistory;
use App\Models\EbookShelf;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles, HasApiTokens;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'role',
        'is_active', 'two_factor_enabled', 'two_factor_secret',
        'last_login_at', 'last_login_ip',
        // new fields
        'nim', 'nip', 'faculty', 'study_program',
        'avatar', 'bio', 'registration_number',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function documents(): HasMany   { return $this->hasMany(Document::class); }
    public function accessLogs(): HasMany  { return $this->hasMany(AccessLog::class); }
    public function ebooks(): HasMany      { return $this->hasMany(Ebook::class); }
    public function ebookLoans(): HasMany  { return $this->hasMany(EbookLoan::class); }
    public function ebookFavorites(): HasMany { return $this->hasMany(EbookFavorite::class); }
    public function readingHistories(): HasMany { return $this->hasMany(ReadingHistory::class); }
    public function ebookShelves(): HasMany { return $this->hasMany(EbookShelf::class); }
    public function activityLogs(): HasMany { return $this->hasMany(ActivityLog::class); }

    // ── Role helpers ────────────────────────────────────────────
    public function isAdmin(): bool     { return $this->role === 'admin'; }
    public function isLecturer(): bool  { return $this->role === 'lecturer'; }
    public function isLibrarian(): bool { return $this->role === 'librarian'; }
    public function isMahasiswa(): bool { return $this->role === 'mahasiswa'; }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=10b981&color=fff';
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithRole($query, $role)
    {
        return $query->where('role', $role);
    }
}
