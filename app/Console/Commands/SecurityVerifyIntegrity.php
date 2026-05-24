<?php

namespace App\Console\Commands;

use App\Services\FileIntegrityService;
use Illuminate\Console\Command;

class SecurityVerifyIntegrity extends Command
{
    protected $signature = 'security:verify-integrity';
    protected $description = 'Verify integritas file-file kritis (routes, kernel, etc). Jalankan ini secara berkala untuk detect unauthorized modifications.';

    public function handle(FileIntegrityService $service)
    {
        $this->info('🔍 Verifying file integrity...');
        $this->newLine();

        $result = $service->verifyIntegrity();

        if ($result['status'] === 'ok') {
            $this->info('✅ Semua file integrity OK!');
            return Command::SUCCESS;
        }

        if ($result['status'] === 'compromised') {
            $this->error('❌ INTEGRITY VIOLATION DETECTED!');
            $this->newLine();

            $this->warn('Modified Files:');
            foreach ($result['modified'] as $file) {
                $this->line("  <fg=red>✗</> {$file['file']} ({$file['severity']})");
                if (isset($file['expected'])) {
                    $this->line("     Expected: {$file['expected']}");
                    $this->line("     Current:  {$file['current']}");
                }
            }

            $this->newLine();
            $this->warn('🚨 SECURITY ALERT: Hubungi tim security segera!');
            return Command::FAILURE;
        }

        if (!empty($result['errors'])) {
            $this->error('❌ Verification errors:');
            foreach ($result['errors'] as $error) {
                $this->line("  <fg=red>✗</> {$error}");
            }
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
