<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * TRAIT: HasDublinCore
 * 
 * Trait ini menyediakan standardisasi Dublin Core Metadata
 * untuk semua Model yang merepresentasikan resource yang bisa diindeks
 * 
 * Dublin Core adalah metadata standard internasional untuk 
 * resource discovery yang digunakan oleh search engines, 
 * SINTA, GARUDA, Google Scholar, dll.
 * 
 * @see https://www.dublincore.org/specifications/dublin-core/dcmi-terms/
 */
trait HasDublinCore
{
    /**
     * Dapatkan seluruh Dublin Core metadata sebagai array
     * 
     * Format output sesuai dengan standar Dublin Core Metadata Element Set
     * 
     * @return array
     */
    public function getDublinCoreMetadata(): array
    {
        return [
            // ================================================
            // REQUIRED FIELDS (Wajib ada untuk indexing)
            // ================================================
            
            'dc:title' => $this->getAttribute('title'),
            /**
             * Judul resource. Harus jelas, singkat, dan representatif.
             * Contoh: "Sistem Informasi Penjualan Online untuk UKM"
             */
            
            'dc:creator' => $this->getCreators(),
            /**
             * Penulis/Pengarang. PENTING: Gunakan format "Nama Lengkap" TANPA gelar akademik.
             * SALAH: "Dr. Budi Santoso, S.T., M.Eng."
             * BENAR: "Budi Santoso"
             * 
             * Implementasi validasi ketat di form upload untuk mencegah kesalahan user.
             */
            
            'dc:subject' => $this->getSubjects(),
            /**
             * Subjek/Keywords/Program Studi yang diinformasikan dari Subjects table
             * Gunakan vocabulary terkontrol untuk konsistensi indexing
             */
            
            'dc:description' => $this->getAttribute('abstract') ?? $this->getAttribute('description'),
            /**
             * Deskripsi atau abstrak. Minimal 50 karakter untuk SEO.
             * Critical untuk snippet di search engine results.
             */
            
            'dc:publisher' => 'Universitas Muhammadiyah Lampung',
            /**
             * Publisher - Dalam konteks kampus, ini adalah institusi universitas
             * Fixed untuk semua dokumen dari repository ini
             */
            
            'dc:date' => $this->formatDateISO8601($this->getAttribute('publication_year')),
            /**
             * Tanggal publikasi. Format YYYY untuk tahun, atau YYYY-MM-DD untuk lengkap.
             * Gunakan ISO 8601 format untuk standardisasi
             */
            
            'dc:type' => $this->getAttribute('type') ?? $this->getCollectionType(),
            /**
             * Tipe resource. Referensi dari DCMI Type Vocabulary:
             * - Collection
             * - Dataset
             * - Event
             * - Image
             * - InteractiveResource
             * - Service
             * - Software
             * - Sound
             * - Text
             * - PhysicalObject
             */
            
            'dc:identifier' => $this->generateDublinCoreIdentifier(),
            /**
             * Pengidentifikasi unik. Bisa berupa:
             * - UUID internal: "uuid:{uuid}"
             * - DOI jika ada: "doi:10.xxxx/xxxxx"
             * - URL: "https://repository.uml.ac.id/doc/{id}"
             * 
             * Format untuk OAI-PMH: oai:uml.ac.id:doc/{id}
             */
            
            'dc:language' => $this->getAttribute('language') ?? 'id',
            /**
             * Bahasa dokumen. Format ISO 639-1 (id, en, dsb)
             */
            
            // ================================================
            // OPTIONAL FIELDS (Lebih baik jika ada)
            // ================================================
            
            'dc:relation' => $this->getRelatedResources() ?? null,
            /**
             * Relasi ke resource lain yang terkait
             */
            
            'dc:coverage' => null,
            /**
             * Cakupan geografis atau temporal dari content
             */
            
            'dc:rights' => $this->getAttribute('rights') ?? 'Creative Commons Attribution 4.0',
            /**
             * Informasi hak cipta dan lisensi
             */
            
            'dc:source' => null,
            /**
             * Source/asal resource jika merupakan derivative
             */
            
            'dc:format' => $this->getAttribute('file_type') ?? 'application/pdf',
            /**
             * Format file. Gunakan MIME types: application/pdf, text/html, dsb
             */
        ];
    }

    /**
     * Dapatkan nama-nama creator/author sebagai array atau string
     * 
     * @return array|string
     */
    protected function getCreators()
    {
        if (method_exists($this, 'creators')) {
            return $this->creators()->pluck('name')->toArray();
        }

        return explode(';', $this->getAttribute('authors') ?? '');
    }

    /**
     * Dapatkan list subjects/keywords
     * 
     * @return array
     */
    protected function getSubjects(): array
    {
        if (method_exists($this, 'subjects')) {
            return $this->subjects()->pluck('name')->toArray();
        }

        $keywords = $this->getAttribute('keywords');
        return $keywords ? explode(',', $keywords) : [];
    }

    /**
     * Format tahun ke ISO 8601 date format
     * 
     * @param mixed $year
     * @return string|null
     */
    protected function formatDateISO8601($year): ?string
    {
        if (!$year) {
            return null;
        }

        // Jika tahun saja (YYYY)
        if (strlen((string)$year) === 4) {
            return "{$year}-01-01";
        }

        // Jika sudah format full datetime
        return $year;
    }

    /**
     * Generate Identifier dengan format OAI-PMH
     * 
     * Format: oai:{institution}:{resource-type}/{id}
     * Contoh: oai:uml.ac.id:doc/550e8400-e29b-41d4-a716-446655440000
     * 
     * @return string
     */
    protected function generateDublinCoreIdentifier(): string
    {
        $baseUrl = config('app.url');
        $institutionId = 'uml.ac.id';
        $resourceType = 'doc';
        $identifier = $this->getAttribute('uuid') ?? $this->getAttribute('id');

        return "oai:{$institutionId}:{$resourceType}/{$identifier}";
    }

    /**
     * Dapatkan kategori dari relationship
     * 
     * @return string|null
     */
    protected function getCollectionType(): ?string
    {
        try {
            $category = $this->relationLoaded('category') ? $this->getRelationValue('category') : null;
            return $category?->name ?? null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get all relations jika ada
     * 
     * @return array|null
     */
    protected function getRelatedResources(): ?array
    {
        // Placeholder untuk future implementation
        return null;
    }

    /**
     * Convert Dublin Core metadata to OAI_DC XML format
     * 
     * Digunakan untuk OAI-PMH endpoint
     * 
     * @return string - XML string
     */
    public function toDublinCoreXml(): string
    {
        $metadata = $this->getDublinCoreMetadata();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<oai_dc:dc xmlns:oai_dc="http://www.openarchives.org/OAI/2.0/oai_dc/"' . "\n";
        $xml .= '           xmlns:dc="http://purl.org/dc/elements/1.1/">' . "\n";

        foreach ($metadata as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            if (is_array($value)) {
                foreach ($value as $item) {
                    $xml .= "    <{$key}>" . htmlspecialchars($item) . "</{$key}>\n";
                }
            } else {
                $xml .= "    <{$key}>" . htmlspecialchars($value) . "</{$key}>\n";
            }
        }

        $xml .= '</oai_dc:dc>';

        return $xml;
    }

    /**
     * Validate Dublin Core metadata untuk compliance
     * 
     * Check bahwa field-field required sudah terisi dengan benar
     * 
     * @return array - Array errors jika ada
     */
    public function validateDublinCoreCompliance(): array
    {
        $errors = [];
        $metadata = $this->getDublinCoreMetadata();

        // Check required fields
        $required = ['dc:title', 'dc:creator', 'dc:date', 'dc:identifier'];

        foreach ($required as $field) {
            if (empty($metadata[$field])) {
                $errors[] = "Dublin Core field '{$field}' is required but empty";
            }
        }

        // Validasi format creator (no academic degrees)
        $creators = $metadata['dc:creator'] ?? [];
        foreach ((array)$creators as $creator) {
            if (preg_match('/\b(Dr|Ir|Prof|S\.T\.|S\.E\.|M\.Eng|M\.T\.|Ph\.D)/', $creator)) {
                $errors[] = "Creator '{$creator}' contains academic degrees. Please use plain name only.";
            }
        }

        // Validasi format tahun
        $date = $metadata['dc:date'] ?? null;
        if ($date && !preg_match('/^\d{4}(-\d{2}-\d{2})?$/', $date)) {
            $errors[] = "Date '{$date}' is not in valid ISO 8601 format";
        }

        return $errors;
    }
}
