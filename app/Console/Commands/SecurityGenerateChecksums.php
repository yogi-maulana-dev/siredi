<?php

namespace App\Console\Commands;

use App\Services\FileIntegrityService;
use Illuminate\Console\Command;

class SecurityGenerateChecksums extends Command
{
    protected $signature = 'security:generate-checksums';
    protected $description = 'Generate SHA-256 checksums untuk semua protected files (routes, kernel, etc). Jalankan setelah deployment.';

    public function handle(FileIntegrityService $service)
    {
        $this->info('🔐 Generating checksums untuk protected files...');
        $this->newLine();

        $checksums = $service->generateChecksums();

        foreach ($checksums as $file => $hash) {
            $this->line("<fg=green>✓</> <fg=cyan>{$file}</>");
            $this->line("   SHA-256: {$hash}");
        }

        $this->newLine();
        $this->info('✅ Checksums generated dan disimpan ke storage/security/checksums.json');
        $this->warn('⚠️  Simpan output ini di file backup untuk referensi');
    }
}
