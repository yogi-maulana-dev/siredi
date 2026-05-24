<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Request as RequestFacade;

/**
 * FILE INTEGRITY SERVICE
 * 
 * Melindungi file-file kritis dari modifikasi unauthorized
 * Menggunakan SHA-256 checksums untuk deteksi perubahan
 * 
 * Perlindungan untuk:
 * - routes/api.php
 * - routes/web.php
 * - routes/console.php
 * - app/Providers/RouteServiceProvider.php
 */
class FileIntegrityService
{
    /**
     * File-file kritis yang perlu dilindungi
     */
    protected const PROTECTED_FILES = [
        'routes/api.php',
        'routes/web.php',
        'routes/console.php',
        'app/Providers/RouteServiceProvider.php',
        'app/Http/Kernel.php',
        'config/app.php',
    ];

    /**
     * Lokasi penyimpanan checksum
     */
    protected const CHECKSUM_PATH = 'security/checksums.json';

    /**
     * Generate checksums untuk semua protected files
     * Jalankan ini setelah deployment
     */
    public function generateChecksums(): array
    {
        $checksums = [];

        foreach (self::PROTECTED_FILES as $file) {
            $path = base_path($file);
            
            if (!File::exists($path)) {
                Log::warning("Protected file not found for checksum: {$file}");
                continue;
            }

            $checksums[$file] = hash_file('sha256', $path);
            Log::info("Checksum generated for: {$file}");
        }

        // Simpan checksums ke storage (tidak bisa diakses dari web)
        Storage::disk('local')->put(self::CHECKSUM_PATH, json_encode($checksums, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $checksums;
    }

    /**
     * Verifikasi integritas semua protected files
     * 
     * @return array dengan status dan file yang berubah
     */
    public function verifyIntegrity(): array
    {
        $result = [
            'status' => 'ok',
            'modified' => [],
            'missing' => [],
            'errors' => [],
        ];

        try {
            // Load stored checksums
            if (!Storage::disk('local')->exists(self::CHECKSUM_PATH)) {
                $result['status'] = 'error';
                $result['errors'][] = 'Checksum file not found. Run: php artisan security:generate-checksums';
                return $result;
            }

            $storedChecksums = json_decode(
                Storage::disk('local')->get(self::CHECKSUM_PATH),
                true
            );

            // Verify setiap file
            foreach (self::PROTECTED_FILES as $file) {
                $path = base_path($file);

                // File tidak ada
                if (!File::exists($path)) {
                    $result['modified'][] = [
                        'file' => $file,
                        'reason' => 'FILE_DELETED',
                        'severity' => 'HIGH',
                    ];
                    Log::critical("Protected file deleted: {$file}");
                    continue;
                }

                // File tidak ada di checksum (mungkin file baru)
                if (!isset($storedChecksums[$file])) {
                    Log::warning("File not in checksums (new?): {$file}");
                    continue;
                }

                // Hitung checksum current
                $currentChecksum = hash_file('sha256', $path);
                $storedChecksum = $storedChecksums[$file];

                // Checksum tidak cocok = file diubah
                if ($currentChecksum !== $storedChecksum) {
                    $result['status'] = 'compromised';
                    $result['modified'][] = [
                        'file' => $file,
                        'expected' => $storedChecksum,
                        'current' => $currentChecksum,
                        'severity' => 'CRITICAL',
                    ];

                    Log::critical("File integrity violation detected: {$file}", [
                        'expected_hash' => $storedChecksum,
                        'current_hash' => $currentChecksum,
                        'path' => $path,
                    ]);
                }
            }
        } catch (\Exception $e) {
            $result['status'] = 'error';
            $result['errors'][] = $e->getMessage();
            Log::error("File integrity check error: " . $e->getMessage());
        }

        return $result;
    }

    /**
     * Set file permissions untuk protected files
     * Hanya readable oleh web server, tidak writable
     */
    public function setFilePermissions(): array
    {
        $result = [
            'success' => [],
            'failed' => [],
        ];

        foreach (self::PROTECTED_FILES as $file) {
            $path = base_path($file);

            if (!File::exists($path)) {
                continue;
            }

            try {
                // Set file permission ke 444 (read-only untuk semua)
                chmod($path, 0444);
                
                $result['success'][] = [
                    'file' => $file,
                    'permission' => '0444 (read-only)',
                ];

                Log::info("File permissions set to read-only: {$file}");
            } catch (\Exception $e) {
                $result['failed'][] = [
                    'file' => $file,
                    'error' => $e->getMessage(),
                ];

                Log::error("Failed to set permissions for {$file}: " . $e->getMessage());
            }
        }

        return $result;
    }

    /**
     * Restore write permissions untuk development
     * HANYA untuk development environment, JANGAN di production!
     */
    public function restoreWritePermissions(): array
    {
        if (app()->isProduction()) {
            Log::warning("Attempted to restore write permissions in PRODUCTION environment");
            return [
                'error' => 'Cannot restore write permissions in production',
            ];
        }

        $result = [
            'success' => [],
            'failed' => [],
        ];

        foreach (self::PROTECTED_FILES as $file) {
            $path = base_path($file);

            if (!File::exists($path)) {
                continue;
            }

            try {
                // Set file permission ke 644 (rw-r--r--)
                chmod($path, 0644);

                $result['success'][] = [
                    'file' => $file,
                    'permission' => '0644 (readable, writable by owner)',
                ];

                Log::info("File permissions restored for: {$file}");
            } catch (\Exception $e) {
                $result['failed'][] = [
                    'file' => $file,
                    'error' => $e->getMessage(),
                ];

                Log::error("Failed to restore permissions for {$file}: " . $e->getMessage());
            }
        }

        return $result;
    }

    /**
     * Monitor file modifications secara real-time
     * Call ini di middleware untuk detect unauthorized changes
     */
    public function checkForSuspiciousActivity(): ?array
    {
        $integrity = $this->verifyIntegrity();

        if ($integrity['status'] !== 'ok') {
            // Ada perubahan - log sebagai security incident
            $ipAddress = RequestFacade::ip();
            $userAgent = RequestFacade::userAgent();
            
            Log::alert('SECURITY ALERT: File integrity violation detected', [
                'modified_files' => $integrity['modified'],
                'timestamp' => now()->toIso8601String(),
                'ip_address' => is_string($ipAddress) ? $ipAddress : (is_array($ipAddress) ? implode(',', $ipAddress) : '0.0.0.0'),
                'user_agent' => is_string($userAgent) ? $userAgent : '',
            ]);

            return $integrity;
        }

        return null;
    }

    /**
     * Get list protected files
     */
    public function getProtectedFiles(): array
    {
        return self::PROTECTED_FILES;
    }

    /**
     * Dapatkan stored checksums
     */
    public function getStoredChecksums(): array
    {
        if (!Storage::disk('local')->exists(self::CHECKSUM_PATH)) {
            return [];
        }

        return json_decode(
            Storage::disk('local')->get(self::CHECKSUM_PATH),
            true
        );
    }
}
