<?php

namespace App\Console\Commands;

use App\Services\FileIntegrityService;
use Illuminate\Console\Command;

class SecurityLockFiles extends Command
{
    protected $signature = 'security:lock-files';
    protected $description = 'Set file permissions ke read-only (0444) untuk protected files. Jalankan di production setelah deploy!';

    public function handle(FileIntegrityService $service)
    {
        if (!$this->confirm('⚠️  Set protected files to READ-ONLY? This will prevent accidental modifications.')) {
            $this->info('Dibatalkan');
            return Command::SUCCESS;
        }

        $this->info('🔒 Setting file permissions to read-only...');
        $this->newLine();

        $result = $service->setFilePermissions();

        if (!empty($result['success'])) {
            $this->info('✅ Successfully locked:');
            foreach ($result['success'] as $item) {
                $this->line("  <fg=green>✓</> {$item['file']} -> {$item['permission']}");
            }
        }

        if (!empty($result['failed'])) {
            $this->error('❌ Failed to lock:');
            foreach ($result['failed'] as $item) {
                $this->line("  <fg=red>✗</> {$item['file']} - {$item['error']}");
            }
        }

        $this->newLine();
        $this->info('ℹ️  Untuk modify files di development, jalankan: php artisan security:unlock-files');
    }
}
