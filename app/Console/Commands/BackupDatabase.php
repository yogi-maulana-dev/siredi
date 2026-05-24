<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * BACKUP DATABASE COMMAND
 *
 * Backup database PostgreSQL ke storage/app/backups dengan pg_dump.
 *
 * Penggunaan:
 *   php artisan db:backup                       # Backup sekarang
 *   php artisan db:backup --keep=7              # Simpan 7 backup terakhir
 *
 * Scheduling (di routes/console.php atau bootstrap/app.php):
 *   Schedule::command('db:backup --keep=14')->daily()->at('02:00');
 */
class BackupDatabase extends Command
{
    protected $signature   = 'db:backup {--keep=7 : Jumlah backup terakhir yang disimpan}';
    protected $description = 'Backup database PostgreSQL ke storage/backups';

    public function handle(): int
    {
        $cfg     = config('database.connections.pgsql');
        $dir     = storage_path('app/backups');
        $stamp   = now()->format('Y-m-d_His');
        $file    = "{$dir}/backup_{$cfg['database']}_{$stamp}.sql";

        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $this->info("📦 Memulai backup database: {$cfg['database']}");

        // Cari pg_dump
        $pgDump = $this->findPgDump();
        if (!$pgDump) {
            $this->error('pg_dump tidak ditemukan di PATH. Install PostgreSQL CLI atau set PATH.');
            return Command::FAILURE;
        }

        // Build command
        $env = "PGPASSWORD=" . escapeshellarg($cfg['password']);
        $cmd = sprintf(
            '%s -h %s -p %s -U %s -d %s -f %s --no-password 2>&1',
            escapeshellarg($pgDump),
            escapeshellarg($cfg['host']),
            escapeshellarg($cfg['port']),
            escapeshellarg($cfg['username']),
            escapeshellarg($cfg['database']),
            escapeshellarg($file)
        );

        // Set env var di Windows pakai 'set', di Linux pakai prefix
        $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
        $fullCmd   = $isWindows
            ? "set PGPASSWORD=" . $cfg['password'] . " && " . str_replace('--no-password 2>&1', '--no-password', $cmd)
            : $env . ' ' . $cmd;

        exec($fullCmd, $output, $exitCode);

        if ($exitCode !== 0 || !file_exists($file) || filesize($file) === 0) {
            $this->error('Backup gagal. Output:');
            $this->line(implode("\n", $output));
            return Command::FAILURE;
        }

        $size = round(filesize($file) / 1024, 2);
        $this->info("✅ Backup berhasil: " . basename($file) . " ({$size} KB)");

        // Rotasi backup lama
        $this->rotateBackups($dir, (int) $this->option('keep'));

        return Command::SUCCESS;
    }

    private function findPgDump(): ?string
    {
        $candidates = [
            'pg_dump',
            'pg_dump.exe',
            'C:\\Program Files\\PostgreSQL\\18\\bin\\pg_dump.exe',
            'C:\\Program Files\\PostgreSQL\\17\\bin\\pg_dump.exe',
            'C:\\Program Files\\PostgreSQL\\16\\bin\\pg_dump.exe',
            'C:\\Program Files\\PostgreSQL\\15\\bin\\pg_dump.exe',
            '/usr/bin/pg_dump',
            '/usr/local/bin/pg_dump',
        ];

        foreach ($candidates as $path) {
            if (is_executable($path)) return $path;
        }

        // Try via 'where' (Windows) / 'which' (Unix)
        $cmd = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? 'where pg_dump' : 'which pg_dump';
        $out = trim((string) shell_exec($cmd));
        $first = strtok($out, "\r\n");
        return $first && file_exists($first) ? $first : null;
    }

    private function rotateBackups(string $dir, int $keep): void
    {
        $files = glob("{$dir}/backup_*.sql");
        if (!$files) return;

        usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));

        foreach (array_slice($files, $keep) as $old) {
            @unlink($old);
            $this->line("🗑️  Hapus backup lama: " . basename($old));
        }
    }
}
