<?php

namespace App\Services;

use App\Enums\OaiVerbEnum;
use App\Models\Document;
use App\Models\Collection;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;

/**
 * OAI-PMH SERVICE
 * 
 * Service untuk menangani logic OAI-PMH Protocol v2.0
 * Mengikuti standar Open Archives Initiative Protocol
 * 
 * Reference: https://www.openarchives.org/OAI/openarchivesprotocol.html
 * 
 * OAI-PMH adalah protocol untuk metadata harvesting yang memungkinkan
 * indexing systems (SINTA, GARUDA, Google Scholar) untuk secara otomatis
 * mengambil metadata dari repository kita.
 */
class OaiPmhService
{
    protected const RECORDS_PER_PAGE = 100;
    protected const METADATA_NAMESPACE = 'oai_dc';
    
    /**
     * Handle Identify verb
     * 
     * Memberikan informasi tentang repository
     * 
     * @return array
     */
    public function handleIdentify(): array
    {
        return [
            'repositoryName' => 'SIREDI - SISTEM INFORMASI REPOSITORI DIGITAL',
            'baseURL' => config('app.url') . '/api/oai',
            'protocolVersion' => '2.0',
            'adminEmail' => config('mail.from.address'),
            'earliestDatestamp' => $this->getEarliestDatestamp(),
            'deletedRecord' => 'transient',
            'granularity' => 'YYYY-MM-DDThh:mm:ssZ',
            'compression' => ['gzip'],
            'description' => [
                'oai-identifier' => [
                    'scheme' => 'oai',
                    'repositoryIdentifier' => $this->getRepositoryHost(),
                    'delimiter' => ':',
                    'sampleIdentifier' => 'oai:uml.ac.id:doc/550e8400-e29b-41d4-a716-446655440000',
                ],
            ],
        ];
    }

    /**
     * Handle ListSets verb
     * 
     * List semua sets (collections) yang tersedia
     * Sets digunakan untuk partisi data di repository
     * 
     * @return array
     */
    public function handleListSets(): array
    {
        $collections = Collection::query()
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $sets = [];

        foreach ($collections as $collection) {
            $sets[] = [
                'setSpec' => $this->generateSetSpec($collection),
                'setName' => $collection->name,
                'setDescription' => $collection->description,
            ];
        }

        return [
            'sets' => $sets,
            'cursor' => null,
        ];
    }

    /**
     * Handle ListIdentifiers verb
     * 
     * List record identifiers dengan metadata minimal (header only)
     * Lebih ringan dari ListRecords, cocok untuk periodical harvesting
     * 
     * @param array $params - Query parameters
     * @return array
     */
    public function handleListIdentifiers(array $params): array
    {
        $params = $this->validateListParams($params);

        $query = $this->buildDocumentQuery($params);
        $documents = $query
            ->paginate(self::RECORDS_PER_PAGE, ['*'], 'page', $params['page'] ?? 1);

        $identifiers = [];

        foreach ($documents as $doc) {
            $identifiers[] = [
                'header' => $doc->toOaiHeader(),
                'status' => $doc->getOaiStatus(),
            ];
        }

        return [
            'identifiers' => $identifiers,
            'pagination' => [
                'total' => $documents->total(),
                'per_page' => $documents->perPage(),
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
            ],
        ];
    }

    /**
     * Handle ListRecords verb
     * 
     * List record lengkap dengan metadata
     * 
     * @param array $params
     * @return array
     */
    public function handleListRecords(array $params): array
    {
        $params = $this->validateListParams($params);

        $query = $this->buildDocumentQuery($params);
        $documents = $query
            ->paginate(self::RECORDS_PER_PAGE, ['*'], 'page', $params['page'] ?? 1);

        $records = [];

        foreach ($documents as $doc) {
            $records[] = [
                'record' => $doc->toOaiRecord(),
            ];
        }

        return [
            'records' => $records,
            'pagination' => [
                'total' => $documents->total(),
                'per_page' => $documents->perPage(),
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
            ],
        ];
    }

    /**
     * Handle GetRecord verb
     * 
     * Get single record berdasarkan OAI identifier
     * 
     * @param string $identifier - OAI identifier (format: oai:uml.ac.id:doc/id)
     * @param string $metadataPrefix - Metadata format (default: oai_dc)
     * @return array|null
     */
    public function handleGetRecord(string $identifier, string $metadataPrefix = 'oai_dc'): ?array
    {
        // Parse OAI identifier
        $id = $this->parseOaiIdentifier($identifier);

        if (!$id) {
            return null;
        }

        $document = Document::query()
            ->where('uuid', $id)
            ->orWhere('id', $id)
            ->first();

        if (!$document) {
            return null;
        }

        return [
            'record' => $document->toOaiRecord(),
            'metadataPrefix' => $metadataPrefix,
        ];
    }

    /**
     * Handle ListMetadataFormats verb
     * 
     * List supported metadata formats
     * 
     * @return array
     */
    public function handleListMetadataFormats(): array
    {
        return [
            'formats' => [
                [
                    'metadataPrefix' => 'oai_dc',
                    'schema' => 'http://www.openarchives.org/OAI/2.0/oai_dc.xsd',
                    'metadataNamespace' => 'http://www.openarchives.org/OAI/2.0/oai_dc/',
                ],
                [
                    'metadataPrefix' => 'mods',
                    'schema' => 'http://www.loc.gov/standards/mods/v3/mods-3-7.xsd',
                    'metadataNamespace' => 'http://www.loc.gov/mods/v3',
                ],
            ],
        ];
    }

    /**
     * Helper: Validate list parameters (dari, sampai, set, metadataPrefix)
     * 
     * @param array $params
     * @return array
     * @throws \InvalidArgumentException
     */
    protected function validateListParams(array $params): array
    {
        $validated = [
            'from' => null,
            'until' => null,
            'set' => $params['set'] ?? null,
            'metadataPrefix' => $params['metadataPrefix'] ?? 'oai_dc',
            'page' => (int)($params['page'] ?? 1),
        ];

        // Validasi tanggal
        if (!empty($params['from'])) {
            try {
                $validated['from'] = Carbon::parse($params['from']);
            } catch (\Exception $e) {
                throw new \InvalidArgumentException('Invalid "from" date format');
            }
        }

        if (!empty($params['until'])) {
            try {
                $validated['until'] = Carbon::parse($params['until']);
            } catch (\Exception $e) {
                throw new \InvalidArgumentException('Invalid "until" date format');
            }
        }

        return $validated;
    }

    /**
     * Helper: Build query dengan filter yang diberikan
     * 
     * @param array $params
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function buildDocumentQuery(array $params)
    {
        $query = Document::query()
            ->where('status', 'published')
            ->with('category', 'subjects');

        // Filter by date range
        if ($params['from']) {
            $query->where('updated_at', '>=', $params['from']);
        }

        if ($params['until']) {
            $query->where('updated_at', '<=', $params['until']);
        }

        // Filter by set (category slug)
        if ($params['set']) {
            $query->whereHas('category', function ($q) use ($params) {
                $q->where('slug', $params['set']);
            });
        }

        return $query->orderBy('updated_at', 'desc');
    }

    /**
     * Helper: Generate set spec dari collection
     * 
     * Format: doc_type:category
     * Contoh: journal:article, thesis:masterwork
     * 
     * @param Collection $collection
     * @return string
     */
    protected function generateSetSpec(Collection $collection): string
    {
        return Str::slug($collection->name);
    }

    /**
     * Helper: Parse OAI identifier
     * 
     * Ekstrak ID dari format: oai:uml.ac.id:doc/{id}
     * 
     * @param string $identifier
     * @return string|null
     */
    protected function parseOaiIdentifier(string $identifier): ?string
    {
        // Format: oai:uml.ac.id:doc/{id}
        if (preg_match('/^oai:[^:]+:doc\/(.+)$/', $identifier, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Helper: Get earliest datestamp di repository
     * 
     * @return string
     */
    protected function getEarliestDatestamp(): string
    {
        $earliest = Document::query()
            ->orderBy('created_at', 'asc')
            ->first()?->created_at;

        return $earliest ? $earliest->toIso8601String() : now()->toIso8601String();
    }

    /**
     * Helper: Get repository host from config
     * 
     * @return string
     */
    protected function getRepositoryHost(): string
    {
        $url = (string)config('app.url');
        $host = parse_url($url, PHP_URL_HOST);
        
        return ($host !== null && is_string($host)) ? $host : 'uml.ac.id';
    }
}
