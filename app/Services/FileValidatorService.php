<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

/**
 * FILE VALIDATOR SERVICE
 *
 * Validasi keamanan upload — anti malware, magic bytes,
 * MIME spoofing, dan PHP-injection di nama/konten.
 *
 * Cek yang dilakukan:
 * 1. Magic bytes (signature file asli)
 * 2. Whitelist MIME type
 * 3. Whitelist extension
 * 4. Max size
 * 5. Scan content untuk pola berbahaya (PHP tags, JS dalam PDF, dll)
 * 6. Optional: integrasi ClamAV bila tersedia
 */
class FileValidatorService
{
    private array $allowedMimes = [
        'pdf'  => ['application/pdf', '%PDF-'],
        'epub' => ['application/epub+zip', 'PK'],
        'jpg'  => ['image/jpeg', "\xFF\xD8\xFF"],
        'jpeg' => ['image/jpeg', "\xFF\xD8\xFF"],
        'png'  => ['image/png',  "\x89PNG\r\n\x1A\n"],
        'webp' => ['image/webp', 'RIFF'],
    ];

    /** Pola berbahaya untuk discan */
    private array $maliciousPatterns = [
        '<?php', '<?=', '<%', '<script', 'eval(', 'system(',
        'shell_exec(', 'passthru(', 'exec(', 'base64_decode(',
        '/JavaScript', '/JS ', '/Launch', '/Action /Launch',
    ];

    /**
     * Validate file. Return array of errors (empty = valid).
     */
    public function validate(UploadedFile $file, string $type = 'pdf', int $maxSize = 51200): array
    {
        $errors = [];

        // 1. Ekstensi
        $ext = strtolower($file->getClientOriginalExtension());
        if (!isset($this->allowedMimes[$ext])) {
            $errors[] = "Ekstensi file .{$ext} tidak diizinkan";
            return $errors;
        }

        // 2. Ukuran
        $sizeKB = $file->getSize() / 1024;
        if ($sizeKB > $maxSize) {
            $errors[] = "Ukuran file melebihi {$maxSize} KB (file: " . round($sizeKB) . " KB)";
        }

        // 3. MIME
        [$expectedMime, $expectedMagic] = $this->allowedMimes[$ext];
        if ($file->getMimeType() !== $expectedMime) {
            $errors[] = "MIME type tidak sesuai. Expected {$expectedMime}, got {$file->getMimeType()}";
        }

        // 4. Magic bytes
        $handle = fopen($file->getRealPath(), 'rb');
        if ($handle) {
            $header = fread($handle, 16);
            fclose($handle);
            if (strpos($header, $expectedMagic) !== 0 && strpos($header, $expectedMagic) === false) {
                $errors[] = "Signature file tidak valid (magic bytes mismatch)";
            }
        }

        // 5. Pattern berbahaya
        if (in_array($ext, ['pdf','epub'])) {
            $content = file_get_contents($file->getRealPath(), false, null, 0, 1024 * 1024); // baca 1MB awal
            foreach ($this->maliciousPatterns as $pattern) {
                if (stripos($content, $pattern) !== false) {
                    $errors[] = "File terdeteksi mengandung konten berbahaya: " . htmlspecialchars($pattern);
                    break;
                }
            }
        }

        // 6. Nama file aman
        $name = $file->getClientOriginalName();
        if (preg_match('/[<>:"|?*\x00-\x1f]/', $name)) {
            $errors[] = "Nama file mengandung karakter tidak valid";
        }

        // 7. Optional ClamAV scan (kalau tersedia)
        if (function_exists('cl_scanfile')) {
            $result = cl_scanfile($file->getRealPath());
            if ($result !== false) {
                $errors[] = "Antivirus menemukan ancaman: {$result}";
            }
        }

        return $errors;
    }

    /**
     * Generate safe filename (UUID-based).
     */
    public function safeName(UploadedFile $file): string
    {
        return \Illuminate\Support\Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
    }
}
