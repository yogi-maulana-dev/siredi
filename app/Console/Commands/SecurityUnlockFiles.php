<?php

namespace App\Console\Commands;

use App\Services\FileIntegrityService;
use Illuminate\Console\Command;

class SecurityUnlockFiles extends Command
{
    protected $signature = 'security:unlock-files';
    protected $description = 'Restore write permissions (0644) untuk protected files. HANYA untuk development environment!';

    public function handle(FileIntegrityService $service)
    {
        if (app()->isProduction()) {
            $this->error('❌ Cannot run in PRODUCTION environment!');
            return Command::FAILURE;
        }

        if (!$this->confirm('⚠️  Restore write permissions for development? ONLY do this in development!')) {
            $this->info('Dibatalkan');
            return Command::SUCCESS;
        }

        $this->info('🔓 Restoring write permissions...');
        $this->newLine();

        $result = $service->restoreWritePermissions();

        if (!empty($result['success'])) {
            $this->info('✅ Successfully unlocked:');
            foreach ($result['success'] as $item) {
                $this->line("  <fg=green>✓</> {$item['file']} -> {$item['permission']}");
            }
        }

        if (!empty($result['failed'])) {
            $this->error('❌ Failed to unlock:');
            foreach ($result['failed'] as $item) {
                $this->line("  <fg=red>✗</> {$item['file']} - {$item['error']}");
            }
        }

        $this->newLine();
        $this->warn('⚠️  Remember to run: php artisan security:lock-files before production deployment!');
    }
}
