<?php

namespace App\Traits;

use Carbon\Carbon;

/**
 * TRAIT: HasOaiMetadata
 * 
 * Trait untuk menyimpan dan mengelola OAI-PMH metadata
 * yang digunakan untuk protocol komunikasi dengan indexing systems
 */
trait HasOaiMetadata
{
    /**
     * Generate OAI identifier
     * 
     * Format: oai:{domain}:doc/{id}
     * Contoh: oai:uml.ac.id:doc/550e8400-e29b-41d4-a716-446655440000
     * 
     * @return string
     */
    public function getOaiIdentifier(): string
    {
        $domain = $this->getRepositoryDomain();
        $id = $this->getAttribute('uuid') ?? $this->getAttribute('id');

        return "oai:{$domain}:doc/{$id}";
    }

    /**
     * Get repository domain from config
     */
    protected function getRepositoryDomain(): string
    {
        $url = (string)config('app.url');
        $host = parse_url($url, PHP_URL_HOST);
        
        return ($host !== null && is_string($host)) ? $host : 'uml.ac.id';
    }

    /**
     * Dapatkan OAI timestamp (datestamp)
     * 
     * Format: YYYY-MM-DDTHH:MM:SSZ (ISO 8601 dengan timezone UTC)
     * 
     * @return string
     */
    public function getOaiDatestamp(): string
    {
        $timestamp = $this->getAttribute('updated_at') ?? $this->getAttribute('created_at');

        if ($timestamp instanceof Carbon) {
            return $timestamp->toIso8601String();
        }

        return Carbon::parse($timestamp)->toIso8601String();
    }

    /**
     * Dapatkan OAI sets dari kategori dokumen
     * 
     * @return array
     */
    public function getOaiSets(): array
    {
        try {
            $category = $this->relationLoaded('category') ? $this->getRelationValue('category') : null;
            return $category ? [$category->slug ?? ''] : [];
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Check apakah dokumen ini deleted (for OAI deleted records)
     * 
     * @return bool
     */
    public function isOaiDeleted(): bool
    {
        // Jika menggunakan SoftDeletes
        if (method_exists($this, 'trashed')) {
            return $this->trashed();
        }

        return false;
    }

    /**
     * Dapatkan status OAI (active, deleted)
     * 
     * @return string
     */
    public function getOaiStatus(): string
    {
        return $this->isOaiDeleted() ? 'deleted' : 'active';
    }

    /**
     * Generate OAI Header XML
     * 
     * Format standar OAI-PMH v2.0
     * 
     * @return string
     */
    public function toOaiHeader(): string
    {
        $xml = '<header';

        if ($this->isOaiDeleted()) {
            $xml .= ' status="deleted"';
        }

        $xml .= '>' . "\n";
        $xml .= '  <identifier>' . htmlspecialchars($this->getOaiIdentifier()) . '</identifier>' . "\n";
        $xml .= '  <datestamp>' . $this->getOaiDatestamp() . '</datestamp>' . "\n";

        foreach ($this->getOaiSets() as $set) {
            if ($set) {
                $xml .= '  <setSpec>' . htmlspecialchars($set) . '</setSpec>' . "\n";
            }
        }

        $xml .= '</header>';

        return $xml;
    }

    /**
     * Generate OAI Record XML (Header + Metadata)
     * 
     * Menggunakan Dublin Core XML dari HasDublinCore trait
     * 
     * @return string
     */
    public function toOaiRecord(): string
    {
        $xml = '<record>' . "\n";
        $xml .= $this->toOaiHeader() . "\n";

        if (!$this->isOaiDeleted()) {
            $xml .= '  <metadata>' . "\n";
            $dublinCoreXml = $this->toDublinCoreXml();
            // Indent Dublin Core XML
            $dublinCoreXml = preg_replace('/^/m', '    ', $dublinCoreXml);
            $xml .= $dublinCoreXml . "\n";
            $xml .= '  </metadata>' . "\n";
        }

        $xml .= '</record>';

        return $xml;
    }

    /**
     * Generate OAI ListIdentifiers response (header only)
     * 
     * @return string
     */
    public function toOaiIdentifier(): string
    {
        return $this->toOaiHeader();
    }
}
