<?php

namespace App\Services;

/**
 * WATERMARK SERVICE
 *
 * Tambahkan watermark "MILIK: nama_user · SIREDI UML" ke setiap halaman PDF
 * sebelum di-stream ke pembaca, sebagai bukti otentikasi & anti pembajakan.
 *
 * Implementasi:
 * - Jika package `setasign/fpdi` + `tecnickcom/tcpdf` tersedia → real watermark
 * - Jika tidak → headers HTTP-Disposition + script overlay di reader (client-side)
 *
 * Untuk pemasangan permanen:
 *   composer require setasign/fpdi tecnickcom/tcpdf
 */
class WatermarkService
{
    /**
     * Apply watermark ke PDF dan kembalikan path file watermarked.
     * Cached: kalau watermark sudah dibuat untuk user+ebook ini, kembalikan saja.
     */
    public function apply(string $sourcePath, \App\Models\User $user, \App\Models\Ebook $ebook): string
    {
        $cacheDir = storage_path('app/watermarked');
        if (!is_dir($cacheDir)) mkdir($cacheDir, 0755, true);

        $cacheKey  = md5($user->id . '|' . $ebook->id . '|' . filemtime($sourcePath));
        $cachePath = "{$cacheDir}/{$cacheKey}.pdf";

        if (file_exists($cachePath)) return $cachePath;

        // Coba pakai FPDI bila tersedia (silent skip kalau belum diinstall)
        if (class_exists(\setasign\Fpdi\Tcpdf\Fpdi::class)) {
            try {
                return $this->applyWithFpdi($sourcePath, $cachePath, $user, $ebook);
            } catch (\Throwable $e) {
                \Log::warning('Watermark FPDI failed, fallback to original: ' . $e->getMessage());
            }
        }

        // Fallback: serve original (watermark dilakukan client-side di reader)
        return $sourcePath;
    }

    /**
     * Generate watermark text untuk client-side overlay di reader.
     */
    public function watermarkText(\App\Models\User $user, \App\Models\Ebook $ebook): string
    {
        return sprintf(
            'MILIK %s · %s · SIREDI UML · %s',
            strtoupper($user->name),
            $user->email,
            now()->format('d M Y H:i')
        );
    }

    /** Implementasi dengan FPDI/TCPDF (hanya berjalan jika package tersedia) */
    private function applyWithFpdi(string $sourcePath, string $cachePath, $user, $ebook): string
    {
        $pdf  = new \setasign\Fpdi\Tcpdf\Fpdi();
        $cnt  = $pdf->setSourceFile($sourcePath);
        $text = $this->watermarkText($user, $ebook);

        for ($i = 1; $i <= $cnt; $i++) {
            $tpl  = $pdf->importPage($i);
            $size = $pdf->getTemplateSize($tpl);
            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $pdf->useTemplate($tpl);

            // Diagonal watermark
            $pdf->SetFont('helvetica', 'B', 38);
            $pdf->SetTextColor(220, 220, 220);
            $pdf->StartTransform();
            $pdf->Rotate(45, $size['width']/2, $size['height']/2);
            $pdf->Text($size['width']/2 - 60, $size['height']/2, $text);
            $pdf->StopTransform();
        }

        $pdf->Output($cachePath, 'F');
        return $cachePath;
    }
}
