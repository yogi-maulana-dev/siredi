<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Menu extends Model
{
    protected $fillable = [
        'label',
        'icon',
        'route',
        'permission',
        'order',
        'parent_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Relationship: Parent menu
     */
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    /**
     * Relationship: Child menus (submenus)
     */
    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    /**
     * Scope: Get only active menus
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get only parent menus (no parent_id)
     */
    public function scopeParentOnly($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Check if user has permission to see this menu
     */
    public function canAccess($user = null)
    {
        $user = $user ?? Auth::user();
        
        if (!$user) {
            return false;
        }

        // If no permission required, everyone can see it
        if (!$this->permission) {
            return true;
        }

        // Check if user has the required permission or role
        // Permission can be comma-separated (e.g., "admin,lecturer")
        $permissions = array_map('trim', explode(',', $this->permission));
        
        foreach ($permissions as $perm) {
            // Try as role first
            if ($user->hasRole($perm)) {
                return true;
            }
            // Try as permission
            try {
                if ($user->hasPermissionTo($perm)) {
                    return true;
                }
            } catch (\Exception $e) {
                // Permission doesn't exist, skip
            }
        }
        
        return false;
    }

    /**
     * Get visible children (filtered by permission and active status)
     */
    public function getVisibleChildren($user = null)
    {
        return $this->children()
            ->active()
            ->get()
            ->filter(function ($menu) use ($user) {
                return $menu->canAccess($user);
            });
    }
}

