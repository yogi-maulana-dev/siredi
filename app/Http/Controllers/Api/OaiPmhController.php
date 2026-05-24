<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Enums\OaiVerbEnum;
use App\Services\OaiPmhService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

/**
 * OAI-PMH CONTROLLER
 * 
 * Endpoint: /api/oai
 * 
 * Implementasi standar OAI-PMH v2.0 untuk external indexing systems
 * 
 * Memungkinkan SINTA, GARUDA, Google Scholar untuk mengambil metadata
 * secara otomatis dari repository SIREDI
 * 
 * Usage:
 * - GET /api/oai?verb=Identify
 * - GET /api/oai?verb=ListSets
 * - GET /api/oai?verb=ListIdentifiers&metadataPrefix=oai_dc
 * - GET /api/oai?verb=ListRecords&metadataPrefix=oai_dc
 * - GET /api/oai?verb=GetRecord&identifier=oai:uml.ac.id:doc/123&metadataPrefix=oai_dc
 * - GET /api/oai?verb=ListMetadataFormats
 */
class OaiPmhController extends Controller
{
    protected OaiPmhService $oaiService;

    public function __construct(OaiPmhService $oaiService)
    {
        $this->oaiService = $oaiService;
    }

    /**
     * Main OAI-PMH endpoint
     * 
     * Route: GET /api/oai
     * 
     * @param Request $request
     * @return Response
     */
    public function handle(Request $request): Response
    {
        try {
            // Dapatkan verb dari query parameter
            $verb = $request->query('verb');

            if (!$verb) {
                return $this->xmlError('badRequest', 'Missing required parameter: verb');
            }

            // Validasi verb
            try {
                $verbEnum = OaiVerbEnum::tryFrom($verb);
                if (!$verbEnum) {
                    return $this->xmlError('badVerb', "Illegal verb: {$verb}");
                }
            } catch (\Exception $e) {
                return $this->xmlError('badVerb', "Illegal verb: {$verb}");
            }

            // Route ke handler sesuai verb
            $data = match ($verbEnum) {
                OaiVerbEnum::IDENTIFY => $this->oaiService->handleIdentify(),
                OaiVerbEnum::LIST_SETS => $this->oaiService->handleListSets(),
                OaiVerbEnum::LIST_IDENTIFIERS => $this->oaiService->handleListIdentifiers($request->query()),
                OaiVerbEnum::LIST_RECORDS => $this->oaiService->handleListRecords($request->query()),
                OaiVerbEnum::GET_RECORD => $this->handleGetRecord($request),
                OaiVerbEnum::LIST_METADATA_FORMATS => $this->oaiService->handleListMetadataFormats(),
            };

            if ($data === null) {
                return $this->xmlError('idDoesNotExist', 'The value of the identifier argument is invalid');
            }

            // Generate XML response
            return $this->xmlResponse($data, $verb);

        } catch (\InvalidArgumentException $e) {
            return $this->xmlError('badArgument', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('OAI-PMH Error: ' . $e->getMessage(), [
                'exception' => $e,
                'verb' => $request->query('verb'),
            ]);

            return $this->xmlError('noRecordsMatch', 'An error occurred while processing the request');
        }
    }

    /**
     * Handle GetRecord verb
     * 
     * Memerlukan validasi parameter: identifier dan metadataPrefix
     * 
     * @param Request $request
     * @return array|null
     */
    protected function handleGetRecord(Request $request): ?array
    {
        $identifier = $request->query('identifier');
        $metadataPrefix = $request->query('metadataPrefix', 'oai_dc');

        if (!$identifier) {
            throw new \InvalidArgumentException('Missing required parameter: identifier');
        }

        if (!$metadataPrefix) {
            throw new \InvalidArgumentException('Missing required parameter: metadataPrefix');
        }

        return $this->oaiService->handleGetRecord($identifier, $metadataPrefix);
    }

    /**
     * Generate XML response sesuai OAI-PMH standar
     * 
     * @param array $data
     * @param string $verb
     * @return Response
     */
    protected function xmlResponse(array $data, string $verb): Response
    {
        $xml = $this->generateOaiXmlResponse($data, $verb);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'no-cache',
        ]);
    }

    /**
     * Generate XML error response sesuai OAI-PMH standar
     * 
     * Error codes: badArgument, badVerb, badResumptionToken, cannotDisseminateFormat,
     *              idDoesNotExist, noRecordsMatch, noMetadataFormats, badRequest
     * 
     * @param string $code - Error code
     * @param string $message - Error message
     * @return Response
     */
    protected function xmlError(string $code, string $message): Response
    {
        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<OAI-PMH xmlns="http://www.openarchives.org/OAI/2.0/"
         xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:schemaLocation="http://www.openarchives.org/OAI/2.0/
         http://www.openarchives.org/OAI/2.0/OAI-PMH.xsd">
  <responseDate>{$this->getIso8601Now()}</responseDate>
  <request verb="unknown">{config('app.url')}/api/oai</request>
  <error code="{$code}">
    {$message}
  </error>
</OAI-PMH>
XML;

        return response($xml, 400, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Generate OAI-PMH XML response
     * 
     * @param array $data
     * @param string $verb
     * @return string
     */
    protected function generateOaiXmlResponse(array $data, string $verb): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<OAI-PMH xmlns="http://www.openarchives.org/OAI/2.0/"' . "\n";
        $xml .= '         xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . "\n";
        $xml .= '         xsi:schemaLocation="http://www.openarchives.org/OAI/2.0/' . "\n";
        $xml .= '         http://www.openarchives.org/OAI/2.0/OAI-PMH.xsd">' . "\n";

        $xml .= '  <responseDate>' . $this->getIso8601Now() . '</responseDate>' . "\n";
        $xml .= '  <request verb="' . htmlspecialchars($verb) . '">' . config('app.url') . '/api/oai</request>' . "\n";

        $xml .= '  <' . $verb . '>' . "\n";

        // Handle berbagai response types
        switch ($verb) {
            case 'Identify':
                $xml .= $this->identifyXml($data);
                break;
            case 'ListSets':
                $xml .= $this->listSetsXml($data);
                break;
            case 'ListIdentifiers':
            case 'ListRecords':
                $xml .= $this->listRecordsXml($data);
                break;
            case 'GetRecord':
                $xml .= $this->getRecordXml($data);
                break;
            case 'ListMetadataFormats':
                $xml .= $this->listMetadataFormatsXml($data);
                break;
        }

        $xml .= '  </' . $verb . '>' . "\n";
        $xml .= '</OAI-PMH>';

        return $xml;
    }

    /**
     * Generate Identify response XML
     */
    protected function identifyXml(array $data): string
    {
        $xml = "    <repositoryName>" . htmlspecialchars($data['repositoryName']) . "</repositoryName>\n";
        $xml .= "    <baseURL>" . htmlspecialchars($data['baseURL']) . "</baseURL>\n";
        $xml .= "    <protocolVersion>" . htmlspecialchars($data['protocolVersion']) . "</protocolVersion>\n";
        $xml .= "    <adminEmail>" . htmlspecialchars($data['adminEmail']) . "</adminEmail>\n";
        $xml .= "    <earliestDatestamp>" . htmlspecialchars($data['earliestDatestamp']) . "</earliestDatestamp>\n";
        $xml .= "    <deletedRecord>" . htmlspecialchars($data['deletedRecord']) . "</deletedRecord>\n";
        $xml .= "    <granularity>" . htmlspecialchars($data['granularity']) . "</granularity>\n";

        return $xml;
    }

    /**
     * Generate ListSets response XML
     */
    protected function listSetsXml(array $data): string
    {
        $xml = '';

        foreach ($data['sets'] as $set) {
            $xml .= "    <set>\n";
            $xml .= "      <setSpec>" . htmlspecialchars($set['setSpec']) . "</setSpec>\n";
            $xml .= "      <setName>" . htmlspecialchars($set['setName']) . "</setName>\n";
            if (!empty($set['setDescription'])) {
                $xml .= "      <setDescription>" . htmlspecialchars($set['setDescription']) . "</setDescription>\n";
            }
            $xml .= "    </set>\n";
        }

        return $xml;
    }

    /**
     * Generate ListRecords/ListIdentifiers response XML
     */
    protected function listRecordsXml(array $data): string
    {
        $xml = '';

        foreach ($data['identifiers'] ?? $data['records'] ?? [] as $item) {
            $xml .= $item['header'] ?? $item['record'] ?? '';
        }

        return $xml;
    }

    /**
     * Generate GetRecord response XML
     */
    protected function getRecordXml(array $data): string
    {
        return $data['record'] ?? '';
    }

    /**
     * Generate ListMetadataFormats response XML
     */
    protected function listMetadataFormatsXml(array $data): string
    {
        $xml = '';

        foreach ($data['formats'] as $format) {
            $xml .= "    <metadataFormat>\n";
            $xml .= "      <metadataPrefix>" . htmlspecialchars($format['metadataPrefix']) . "</metadataPrefix>\n";
            $xml .= "      <schema>" . htmlspecialchars($format['schema']) . "</schema>\n";
            $xml .= "      <metadataNamespace>" . htmlspecialchars($format['metadataNamespace']) . "</metadataNamespace>\n";
            $xml .= "    </metadataFormat>\n";
        }

        return $xml;
    }

    /**
     * Get current timestamp dalam format ISO 8601
     */
    protected function getIso8601Now(): string
    {
        return now()->toIso8601String();
    }
}
