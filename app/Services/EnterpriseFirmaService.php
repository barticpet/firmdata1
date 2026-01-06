<?php

namespace App\Services;

use App\Models\Firma;
use App\Models\FirmaFinanciar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;

class EnterpriseFirmaService
{
    /**
     * Obține lista firmelor cu filtrare și paginare optimizată
     */
    public function searchFirme(array $filters = [], int $page = 1, int $perPage = 25)
    {
        try {
            $query = DB::table('firma')
                ->select([
                    'firma_id', 'nume', 'cui', 'judet', 'localitate', 
                    'adresa', 'telefon', 'email', 'cifra_afaceri', 
                    'activitate', 'nume_contact', 'active', 'updated_at'
                ]);

            // Aplicare filtre
            $this->applyFilters($query, $filters);

            // Sortare
            $sortBy = $filters['sort_by'] ?? 'nume';
            $sortDirection = $filters['sort_direction'] ?? 'asc';
            $query->orderBy($sortBy, $sortDirection);

            // Pentru paginare optimizată, folosim offset în loc de skip
            $offset = ($page - 1) * $perPage;
            
            // Clonăm query pentru count
            $totalQuery = clone $query;
            $total = $totalQuery->count();

            // Aplicăm limit și offset
            $items = $query->offset($offset)->limit($perPage)->get();

            // Creăm paginator manual
            $paginator = new LengthAwarePaginator(
                $items,
                $total,
                $perPage,
                $page,
                [
                    'path' => request()->url(),
                    'pageName' => 'page',
                ]
            );

            return $paginator;

        } catch (\Exception $e) {
            Log::error('Eroare searchFirme: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Aplică filtrele pe query
     */
    private function applyFilters($query, array $filters)
    {
        if (!empty($filters['nume'])) {
            $query->where('nume', 'LIKE', $filters['nume'] . '%');
        }

        if (!empty($filters['cui'])) {
            $query->where('cui', 'LIKE', $filters['cui'] . '%');
        }

        if (!empty($filters['judet'])) {
            $query->where('judet', $filters['judet']);
        }

        if (!empty($filters['localitate'])) {
            $query->where('localitate', 'LIKE', $filters['localitate'] . '%');
        }

        if (isset($filters['active'])) {
            $query->where('active', $filters['active']);
        }

        if (!empty($filters['cifra_min'])) {
            $query->where('cifra_afaceri', '>=', $filters['cifra_min']);
        }

        if (!empty($filters['cifra_max'])) {
            $query->where('cifra_afaceri', '<=', $filters['cifra_max']);
        }
    }

    /**
     * Obține detaliile complete ale unei firme
     */
    public function getFirmaDetails($cui)
    {
        try {
            $firma = DB::table('firma')->where('cui', $cui)->first();
            
            if (!$firma) {
                return null;
            }

            // Obține datele financiare
            $dateFinanciare = DB::table('firma_financiar')
                ->where('firma_id', $firma->firma_id)
                ->orderBy('an', 'desc')
                ->limit(5)
                ->get();

            return [
                'firma' => $firma,
                'date_financiare' => $dateFinanciare
            ];

        } catch (\Exception $e) {
            Log::error("Eroare getFirmaDetails pentru CUI {$cui}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Căutare rapidă pentru autocomplete
     */
    public function quickSearch($term, $limit = 15)
    {
        $cacheKey = "quick_search_" . md5($term);
        
        return Cache::remember($cacheKey, 300, function () use ($term, $limit) {
            return DB::table('firma')
                ->select('firma_id', 'nume', 'cui', 'judet', 'localitate')
                ->where(function($query) use ($term) {
                    $query->where('nume', 'LIKE', $term . '%')
                          ->orWhere('cui', 'LIKE', $term . '%');
                })
                ->where('active', '1')
                ->orderBy('nume')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Statistici pentru dashboard
     */
    public function getDashboardStats()
    {
        $cacheKey = 'dashboard_stats_enterprise';
        
        return Cache::remember($cacheKey, 3600, function () {
            return [
                'total_firme' => DB::table('firma')->count(),
                'firme_active' => DB::table('firma')->where('active', '1')->count(),
                'firme_inactive' => DB::table('firma')->where('active', '0')->count(),
                'cu_email' => DB::table('firma')->whereNotNull('email')->where('email', '!=', '')->count(),
                'cu_telefon' => DB::table('firma')->whereNotNull('telefon')->where('telefon', '!=', '')->count(),
                'judete_total' => DB::table('firma')->distinct('judet')->count('judet'),
                'cifra_afaceri_totala' => DB::table('firma')->sum('cifra_afaceri'),
                'rata_active' => round((DB::table('firma')->where('active', '1')->count() / DB::table('firma')->count()) * 100, 2)
            ];
        });
    }

    /**
     * Top județe după numărul de firme
     */
    public function getTopJudete($limit = 15)
    {
        $cacheKey = "top_judete_{$limit}";
        
        return Cache::remember($cacheKey, 3600, function () use ($limit) {
            return DB::table('firma')
                ->select('judet', DB::raw('COUNT(*) as total_firme'))
                ->where('active', '1')
                ->groupBy('judet')
                ->orderBy('total_firme', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Statistici avansate
     */
    public function getAdvancedStats()
    {
        $cacheKey = 'advanced_stats_enterprise';
        
        return Cache::remember($cacheKey, 7200, function () {
            return [
                'distributie_ca' => DB::table('firma')
                    ->selectRaw('
                        SUM(CASE WHEN cifra_afaceri < 100000 THEN 1 ELSE 0 END) as sub_100k,
                        SUM(CASE WHEN cifra_afaceri BETWEEN 100000 AND 500000 THEN 1 ELSE 0 END) as intre_100k_500k,
                        SUM(CASE WHEN cifra_afaceri BETWEEN 500000 AND 1000000 THEN 1 ELSE 0 END) as intre_500k_1m,
                        SUM(CASE WHEN cifra_afaceri > 1000000 THEN 1 ELSE 0 END) as peste_1m
                    ')
                    ->where('active', '1')
                    ->first(),
                
                'top_activitati' => DB::table('firma')
                    ->select('activitate', DB::raw('COUNT(*) as total'))
                    ->where('active', '1')
                    ->whereNotNull('activitate')
                    ->where('activitate', '!=', '')
                    ->groupBy('activitate')
                    ->orderBy('total', 'desc')
                    ->limit(20)
                    ->get()
            ];
        });
    }

    /**
     * Top activități
     */
    public function getTopActivitati($limit = 20)
    {
        return DB::table('firma')
            ->select('activitate', DB::raw('COUNT(*) as total_firme'))
            ->where('active', '1')
            ->whereNotNull('activitate')
            ->where('activitate', '!=', '')
            ->groupBy('activitate')
            ->orderBy('total_firme', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Firme similare pe baza activității
     */
    public function getFirmeSimilare($activitate, $limit = 5)
    {
        if (empty($activitate)) {
            return collect([]);
        }

        return DB::table('firma')
            ->select('firma_id', 'nume', 'cui', 'judet', 'localitate', 'cifra_afaceri')
            ->where('activitate', $activitate)
            ->where('active', '1')
            ->orderBy('cifra_afaceri', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Export firme pentru download
     */
    public function exportFirme(array $filters = [], $limit = 10000)
    {
        $query = DB::table('firma')
            ->select([
                'firma_id', 'nume', 'cui', 'judet', 'localitate', 
                'adresa', 'telefon', 'email', 'cifra_afaceri', 
                'activitate', 'nume_contact', 'active', 'updated_at'
            ]);

        $this->applyFilters($query, $filters);
        
        return $query->limit($limit)->get();
    }

    /**
     * Testează conexiunea la baza de date
     */
    public function testConnection()
    {
        try {
            $count = DB::table('firma')->limit(1)->count();
            
            return [
                'success' => true,
                'message' => 'Conexiunea funcționează!',
                'test_count' => $count
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Eroare conexiune: ' . $e->getMessage()
            ];
        }
    }
}