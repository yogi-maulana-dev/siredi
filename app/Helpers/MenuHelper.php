<?php

use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

if (!function_exists('getMenus')) {
    /**
     * Get all active parent menus accessible by the current user
     */
    function getMenus($user = null) {
        $user = $user ?? Auth::user();
        
        return Menu::parentOnly()
            ->active()
            ->orderBy('order')
            ->get()
            ->filter(function ($menu) use ($user) {
                return $menu->canAccess($user);
            });
    }

    /**
     * Get accessible child menus
     */
    function getChildMenus($parentId, $user = null) {
        $user = $user ?? Auth::user();
        
        return Menu::where('parent_id', $parentId)
            ->active()
            ->orderBy('order')
            ->get()
            ->filter(function ($menu) use ($user) {
                return $menu->canAccess($user);
            });
    }
}
