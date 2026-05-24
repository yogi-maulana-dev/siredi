<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OaiPmhController;
use App\Http\Controllers\Api\V1\EbookApiController;
use App\Http\Controllers\Api\V1\DocumentApiController;

/**
 * ========================================
 * REST API V1 (Public, Cached, Rate-Limited)
 * ========================================
 */
Route::prefix('v1')->middleware('throttle:120,1')->group(function () {

    // E-Books
    Route::get('/ebooks',              [EbookApiController::class, 'index']);
    Route::get('/ebooks/categories',   [EbookApiController::class, 'categories']);
    Route::get('/ebooks/{slug}',       [EbookApiController::class, 'show']);

    // Repository Documents
    Route::get('/documents',           [DocumentApiController::class, 'index']);
    Route::get('/documents/stats',     [DocumentApiController::class, 'stats']);
    Route::get('/documents/{slug}',    [DocumentApiController::class, 'show']);
});

/**
 * ========================================
 * OAI-PMH API ROUTES (Open Archives Initiative)
 * ========================================
 * 
 * Protocol untuk metadata harvesting
 * Memungkinkan indexing systems (SINTA, GARUDA, Google Scholar) 
 * untuk secara otomatis mengambil metadata dari repository
 * 
 * Reference: https://www.openarchives.org/OAI/openarchivesprotocol.html
 */

// OAI-PMH endpoint (public, no authentication required)
Route::get('/oai', [OaiPmhController::class, 'handle'])->name('api.oai');

/**
 * Available OAI-PMH verbs:
 * 
 * GET /api/oai?verb=Identify
 *   Return repository metadata
 * 
 * GET /api/oai?verb=ListSets
 *   List all available sets (collections)
 * 
 * GET /api/oai?verb=ListMetadataFormats
 *   List supported metadata formats
 * 
 * GET /api/oai?verb=ListIdentifiers&metadataPrefix=oai_dc&from=2024-01-01&until=2024-12-31
 *   List record identifiers with optional date range filtering
 * 
 * GET /api/oai?verb=ListRecords&metadataPrefix=oai_dc&from=2024-01-01&until=2024-12-31
 *   List complete records with metadata
 * 
 * GET /api/oai?verb=GetRecord&identifier=oai:uml.ac.id:doc/uuid&metadataPrefix=oai_dc
 *   Get single record by identifier
 */
