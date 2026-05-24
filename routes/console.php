<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// ── Auto-backup database setiap hari jam 02:00 ─────────────
Schedule::command('db:backup --keep=14')->dailyAt('02:00');

// ── Auto-mark loan overdue tiap jam ─────────────────────────
Schedule::call(function () {
    \App\Models\EbookLoan::where('status', 'active')
        ->where('due_date', '<', now())
        ->update(['status' => 'overdue']);
})->hourly()->name('mark-overdue-loans');
