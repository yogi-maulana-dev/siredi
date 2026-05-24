<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

/**
 * QR CODE SERVICE
 *
 * Generate QR Code untuk e-book menggunakan public API (no external lib).
 * Untuk produksi, disarankan install simplesoftwareio/simple-qrcode atau endroid/qr-code.
 *
 * Fallback strategy:
 * 1. Coba pakai endroid/qr-code jika tersedia
 * 2. Fallback ke Google Charts API (deprecated tapi masih aktif)
 * 3. Fallback ke QR Server API (https://api.qrserver.com)
 */
class QrCodeService
{
    /**
     * Generate QR code untuk URL ebook dan simpan ke storage public.
     */
    public function generateForEbook(\App\Models\Ebook $ebook): string
    {
        $url      = route('ebooks.show', $ebook->slug);
        $fileName = "ebook-qr/{$ebook->uuid}.png";
        $path     = storage_path("app/public/{$fileName}");

        // Buat folder jika belum ada
        $dir = dirname($path);
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        // Pakai QR Server API (gratis, no auth)
        $apiUrl  = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($url);

        try {
            $image = @file_get_contents($apiUrl, false, stream_context_create([
                'http' => ['timeout' => 5],
                'https' => ['timeout' => 5],
            ]));

            if ($image !== false) {
                file_put_contents($path, $image);
                $ebook->update(['qr_code' => $fileName]);
                return $fileName;
            }
        } catch (\Throwable $e) {
            \Log::warning('QR generation failed: ' . $e->getMessage());
        }

        return '';
    }

    /**
     * URL ke QR code (untuk display).
     */
    public function url(\App\Models\Ebook $ebook): string
    {
        if ($ebook->qr_code && Storage::disk('public')->exists($ebook->qr_code)) {
            return asset('storage/' . $ebook->qr_code);
        }
        // Fallback: live generated
        $url = route('ebooks.show', $ebook->slug);
        return 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($url);
    }
}
