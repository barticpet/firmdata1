<?php

namespace App\Http\Controllers;

use App\Services\ExternalDatabaseService;
use Illuminate\Http\Request;

class ExternalDataController extends Controller
{
    protected $externalDbService;

    public function __construct(ExternalDatabaseService $externalDbService)
    {
        $this->externalDbService = $externalDbService;
    }

    /**
     * Testează conexiunea la baza de date externă
     */
    public function testConnection()
    {
        $result = $this->externalDbService->testConnection();
        return response()->json($result);
    }

    /**
     * Obține utilizatorii din baza externă
     */
    public function getUsers(Request $request)
    {
        $limit = $request->get('limit', 10);
        $users = $this->externalDbService->getUsers($limit);
        
        return response()->json([
            'data' => $users,
            'count' => $users->count()
        ]);
    }

    /**
     * Obține tabelele din baza externă
     */
    public function getTables()
    {
        $tables = $this->externalDbService->getTables();
        return response()->json(['tables' => $tables]);
    }

    /**
     * Obține structura unui tabel
     */
    public function getTableStructure($tableName)
    {
        $structure = $this->externalDbService->getTableStructure($tableName);
        return response()->json(['structure' => $structure]);
    }
}