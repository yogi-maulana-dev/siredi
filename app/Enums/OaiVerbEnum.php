<?php

namespace App\Enums;

/**
 * OAI-PMH VERB ENUM (v2.0)
 * 
 * Standar verb untuk Open Archives Initiative Protocol
 * Reference: https://www.openarchives.org/OAI/openarchivesprotocol.html
 */
enum OaiVerbEnum: string
{
    // Identify - Get information about repository
    case IDENTIFY = 'Identify';
    
    // ListSets - Get available sets
    case LIST_SETS = 'ListSets';
    
    // ListIdentifiers - Get record identifiers
    case LIST_IDENTIFIERS = 'ListIdentifiers';
    
    // ListRecords - Get full records
    case LIST_RECORDS = 'ListRecords';
    
    // GetRecord - Get single record
    case GET_RECORD = 'GetRecord';
    
    // ListMetadataFormats - Get available metadata formats
    case LIST_METADATA_FORMATS = 'ListMetadataFormats';

    /**
     * Check apakah verb ini memerlukan metadataPrefix parameter
     */
    public function requiresMetadataPrefix(): bool
    {
        return match($this) {
            self::IDENTIFY => false,
            self::LIST_SETS => false,
            self::LIST_IDENTIFIERS => true,
            self::LIST_RECORDS => true,
            self::GET_RECORD => true,
            self::LIST_METADATA_FORMATS => false,
        };
    }

    /**
     * Check apakah verb ini memerlukan identifier parameter
     */
    public function requiresIdentifier(): bool
    {
        return $this === self::GET_RECORD;
    }

    /**
     * Dapatkan supported metadata formats untuk verb ini
     */
    public function supportedFormats(): array
    {
        return [
            'oai_dc' => 'Dublin Core',
            'mods' => 'MODS',
        ];
    }
}
