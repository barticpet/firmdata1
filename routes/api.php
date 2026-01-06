<?php

// API Enterprise pentru 500k+ firme
Route::prefix('firme')->group(function () {
    Route::get('/quick-search', [App\Http\Controllers\EnterpriseFirmaController::class, 'quickSearch']);
    Route::get('/stats-api', [App\Http\Controllers\EnterpriseFirmaController::class, 'getStatsApi']);
    Route::get('/health-check', [App\Http\Controllers\EnterpriseFirmaController::class, 'healthCheck']);
    Route::post('/clear-cache', [App\Http\Controllers\EnterpriseFirmaController::class, 'clearCache']);
    Route::post('/batch-update', [App\Http\Controllers\EnterpriseFirmaController::class, 'batchUpdate']);
    Route::get('/find-duplicates', [App\Http\Controllers\EnterpriseFirmaController::class, 'findDuplicates']);
});

Route::prefix('external')->group(function () {
    Route::get('/test', [ExternalDataController::class, 'testConnection']);
    Route::get('/users', [ExternalDataController::class, 'getUsers']);
    Route::get('/tables', [ExternalDataController::class, 'getTables']);
    Route::get('/table/{name}', [ExternalDataController::class, 'getTableStructure']);
});

Route::apiResource('companies', CompanyController::class);

// Rute adiționale
Route::get('/companies/search/cui', [CompanyController::class, 'searchByCui']);
Route::get('/companies/search/denumire', [CompanyController::class, 'searchByDenumire']);
Route::post('/companies/bulk-import', [CompanyController::class, 'bulkImport']);
Route::get('/companies/statistics', [CompanyController::class, 'statistics']);