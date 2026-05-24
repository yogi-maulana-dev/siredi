<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update old route names to new format with .index suffix
        DB::table('menus')->where('route', 'admin.users')->update(['route' => 'admin.users.index']);
        DB::table('menus')->where('route', 'admin.access-logs')->update(['route' => 'admin.access-logs.index']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert route names back to old format
        DB::table('menus')->where('route', 'admin.users.index')->update(['route' => 'admin.users']);
        DB::table('menus')->where('route', 'admin.access-logs.index')->update(['route' => 'admin.access-logs']);
    }
};
