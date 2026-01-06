<?php

// 1. CREEAZĂ SERVICIUL - app/Services/ExternalDatabaseService.php
<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ExternalDatabaseService
{
    protected $connection;

    public function __construct()
    {
        $this->connection = DB::connection('external_mysql');
    }

    /**
     * Obține firmele din baza de date externă
     */
    public function getCompanies($limit = 50)
    {
        try {
            // Presupunem că tabelul se numește 'companies' sau 'firme'
            // Ajustează numele tabelului și coloanelor după structura ta
            return $this->connection
                ->table('companies') // sau 'firme', 'firms', etc.
                ->select([
                    'id',
                    'name as nume',           // sau doar 'name' dacă e în română
                    'email',
                    'phone as telefon',       // sau 'phone'
                    'address as adresa',      // sau 'address'
                    'cui',                    // Cod Unic de Înregistrare
                    'created_at',
                    'updated_at'
                ])
                ->limit($limit)
                ->orderBy('id', 'desc')
                ->get();
        } catch (Exception $e) {
            Log::error('Eroare la obținerea firmelor: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Caută firme după nume
     */
    public function searchCompaniesByName($searchTerm, $limit = 20)
    {
        try {
            return $this->connection
                ->table('companies')
                ->where('name', 'LIKE', "%{$searchTerm}%")
                ->limit($limit)
                ->get();
        } catch (Exception $e) {
            Log::error('Eroare la căutarea firmelor: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Obține o firmă specifică după CUI
     */
    public function getCompanyByCUI($cui)
    {
        try {
            return $this->connection
                ->table('companies')
                ->where('cui', $cui)
                ->first();
        } catch (Exception $e) {
            Log::error('Eroare la căutarea firmei după CUI: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Obține statistici despre firme
     */
    public function getCompaniesStats()
    {
        try {
            $totalCompanies = $this->connection->table('companies')->count();
            $companiesWithEmail = $this->connection->table('companies')
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->count();
            
            return [
                'total' => $totalCompanies,
                'with_email' => $companiesWithEmail,
                'without_email' => $totalCompanies - $companiesWithEmail
            ];
        } catch (Exception $e) {
            Log::error('Eroare la obținerea statisticilor: ' . $e->getMessage());
            return ['total' => 0, 'with_email' => 0, 'without_email' => 0];
        }
    }

    /**
     * Testează conexiunea
     */
    public function testConnection()
    {
        try {
            $this->connection->getPdo();
            return [
                'status' => 'success',
                'message' => 'Conexiunea la baza de date externă funcționează!'
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Eroare conexiune: ' . $e->getMessage()
            ];
        }
    }
}