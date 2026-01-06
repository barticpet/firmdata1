<?php

namespace App\Http\Controllers;

use App\Services\EnterpriseFirmaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EnterpriseFirmaController extends Controller
{
    protected $firmaService;
    
    public function __construct(EnterpriseFirmaService $firmaService)
    {
        $this->firmaService = $firmaService;
        
        // Set memory limit și timeout pentru operații mari
        ini_set('memory_limit', '1G');
        set_time_limit(300);
    }

    /**
     * Dashboard enterprise cu statistici cached
     */
    public function dashboard()
    {
        try {
            $stats = $this->firmaService->getDashboardStats();
            $topJudete = $this->firmaService->getTopJudete(15);
            
            return view('firme.enterprise-dashboard', compact('stats', 'topJudete'));
            
        } catch (\Exception $e) {
            Log::error('Eroare dashboard enterprise: ' . $e->getMessage());
            
            return view('firme.enterprise-dashboard', [
                'stats' => $this->getEmptyStats(),
                'topJudete' => collect([]),
                'error' => 'Eroare la încărcarea dashboard-ului. Te rog încearcă din nou.'
            ]);
        }
    }

    /**
     * Lista firmelor cu paginare optimizată pentru volume mari
     */
    public function index(Request $request)
    {
        try {
            // Validare și sanitizare input
            $filters = $this->validateAndSanitizeFilters($request);
            $page = max(1, (int) $request->get('page', 1));
            $perPage = min(100, max(10, (int) $request->get('per_page', 25)));

            // Pentru paginile foarte mari, redirectionează la prima pagină
            if ($page > 2000) {
                return redirect()->route('firme.enterprise.index', array_merge($filters, ['page' => 1]))
                    ->with('warning', 'Ați fost redirectat la prima pagină pentru performanță optimă.');
            }

            $firme = $this->firmaService->searchFirme($filters, $page, $perPage);
            
            // Cache judete pentru dropdown
            $topJudete = Cache::remember('top_judete_filter', 3600, function () {
                return $this->firmaService->getTopJudete(42); // Toate județele + București
            });

            return view('firme.enterprise-index', compact('firme', 'filters', 'topJudete'));
            
        } catch (\Exception $e) {
            Log::error('Eroare index enterprise: ' . $e->getMessage());
            
            return view('firme.enterprise-index', [
                'firme' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 25, 1),
                'filters' => [],
                'topJudete' => collect([]),
                'error' => 'Eroare la încărcarea listei de firme.'
            ]);
        }
    }

    /**
     * Detalii firmă optimizate cu cache
     */
    public function show($cui)
    {
        try {
            $data = $this->firmaService->getFirmaDetails($cui);
            
            if (!$data) {
                return redirect()->route('firme.enterprise.index')
                    ->with('error', "Firma cu CUI-ul {$cui} nu a fost găsită.");
            }

            // Adaugă firme similare
            $firmeSimilare = $this->firmaService->getFirmeSimilare($data['firma']->activitate ?? '', 5);
            $data['firme_similare'] = $firmeSimilare;

            return view('firme.enterprise-show', $data);
            
        } catch (\Exception $e) {
            Log::error("Eroare detalii firmă {$cui}: " . $e->getMessage());
            
            return redirect()->route('firme.enterprise.index')
                ->with('error', 'Eroare la încărcarea detaliilor firmei.');
        }
    }

    /**
     * API pentru căutare rapidă (autocomplete)
     */
    public function quickSearch(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'term' => 'required|string|min:2|max:50'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Termenul de căutare trebuie să aibă între 2-50 caractere'
                ], 400);
            }

            $term = trim($request->get('term'));
            $results = $this->firmaService->quickSearch($term, 15);
            
            return response()->json([
                'success' => true,
                'results' => $results,
                'count' => $results->count()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Eroare quick search: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Eroare la căutare'
            ], 500);
        }
    }

    /**
     * API pentru statistici dashboard
     */
    public function getStatsApi()
    {
        try {
            $stats = $this->firmaService->getDashboardStats();
            return response()->json($stats);
            
        } catch (\Exception $e) {
            Log::error('Eroare stats API: ' . $e->getMessage());
            return response()->json($this->getEmptyStats(), 500);
        }
    }

    /**
     * Export optimizat cu streaming pentru fișiere mari
     */
    public function export(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'limit' => 'integer|min:100|max:100000',
                'format' => 'in:csv,excel'
            ]);

            if ($validator->fails()) {
                return redirect()->back()->with('error', 'Parametri de export invalizi.');
            }

            $filters = $this->validateAndSanitizeFilters($request);
            $limit = min(50000, (int) $request->get('limit', 10000));
            $format = $request->get('format', 'csv');
            
            $firme = $this->firmaService->exportFirme($filters, $limit);
            
            if ($format === 'excel') {
                return $this->exportToExcel($firme, $filters);
            }
            
            return $this->exportToCsv($firme, $filters);
            
        } catch (\Exception $e) {
            Log::error('Eroare export: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Eroare la exportul datelor.');
        }
    }

    /**
     * Export CSV cu streaming
     */
    private function exportToCsv($firme, $filters)
    {
        $filename = 'firme_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ];

        return Response::stream(function() use ($firme, $filters) {
            $handle = fopen('php://output', 'w');
            
            // BOM pentru UTF-8
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header CSV
            fputcsv($handle, [
                'ID Firmă', 'Nume', 'CUI', 'Județ', 'Localitate', 
                'Adresă', 'Telefon', 'Email', 'Cifra Afaceri', 'Status',
                'Activitate', 'Contact', 'Data Actualizare'
            ]);

            // Metadata despre export
            fputcsv($handle, []);
            fputcsv($handle, ['# Export generat la: ' . now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, ['# Total înregistrări: ' . $firme->count()]);
            if (!empty($filters)) {
                fputcsv($handle, ['# Filtre aplicate: ' . json_encode($filters)]);
            }
            fputcsv($handle, []);

            // Date în chunk-uri pentru memorie optimizată
            foreach ($firme->chunk(1000) as $chunk) {
                foreach ($chunk as $firma) {
                    fputcsv($handle, [
                        $firma->firma_id,
                        $firma->nume,
                        $firma->cui,
                        $firma->judet,
                        $firma->localitate,
                        $firma->adresa ?? '',
                        $firma->telefon ?? '',
                        $firma->email ?? '',
                        $firma->cifra_afaceri ?? 0,
                        $firma->active == '1' ? 'Activ' : 'Inactiv',
                        $firma->activitate ?? '',
                        $firma->nume_contact ?? '',
                        $firma->updated_at ?? ''
                    ]);
                }
            }
            
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export Excel (implementare simplificată)
     */
    private function exportToExcel($firme, $filters)
    {
        // Pentru implementare completă Excel, folosește PhpSpreadsheet
        // Pentru acum, returnăm CSV cu extensie .xlsx
        $filename = 'firme_export_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        return $this->exportToCsv($firme, $filters)->withHeaders([
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    /**
     * Statistici avansate pentru manageri
     */
    public function advancedStats()
    {
        try {
            $stats = $this->firmaService->getAdvancedStats();
            $basicStats = $this->firmaService->getDashboardStats();
            $topActivitati = $this->firmaService->getTopActivitati(20);
            
            return view('firme.enterprise-stats', compact('stats', 'basicStats', 'topActivitati'));
            
        } catch (\Exception $e) {
            Log::error('Eroare advanced stats: ' . $e->getMessage());
            
            return view('firme.enterprise-stats', [
                'stats' => ['distributie_ca' => null, 'top_activitati' => collect([])],
                'basicStats' => $this->getEmptyStats(),
                'topActivitati' => collect([]),
                'error' => 'Eroare la încărcarea statisticilor avansate.'
            ]);
        }
    }

    /**
     * Clear cache pentru administratori
     */
    public function clearCache(Request $request)
    {
        try {
            $cacheKeys = [
                'dashboard_stats_enterprise',
                'advanced_stats_enterprise',
                'top_judete_filter'
            ];

            $clearedCount = 0;
            
            foreach ($cacheKeys as $key) {
                if (Cache::forget($key)) {
                    $clearedCount++;
                }
            }

            // Curăță și cache-ul pentru căutări
            $searchKeys = Cache::getRedis()->keys('quick_search_*');
            foreach ($searchKeys as $key) {
                Cache::forget(str_replace(config('cache.prefix') . ':', '', $key));
                $clearedCount++;
            }

            Log::info("Cache curățat de admin. Chei șterse: {$clearedCount}");

            return response()->json([
                'success' => true,
                'message' => "Cache-ul a fost curățat cu succes ({$clearedCount} chei șterse)"
            ]);

        } catch (\Exception $e) {
            Log::error('Eroare clear cache: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Eroare la curățarea cache-ului'
            ], 500);
        }
    }

    /**
     * Health check pentru sistem
     */
    public function healthCheck()
    {
        try {
            $startTime = microtime(true);
            
            // Test baza de date
            $dbTest = DB::table('firma')->limit(1)->count();
            $dbTime = round((microtime(true) - $startTime) * 1000, 2);
            
            // Test cache
            $cacheStart = microtime(true);
            Cache::put('health_check_test', 'ok', 10);
            $cacheGet = Cache::get('health_check_test');
            $cacheTime = round((microtime(true) - $cacheStart) * 1000, 2);
            
            // Memoria utilizată
            $memoryUsage = round(memory_get_usage(true) / 1024 / 1024, 2);
            $memoryPeak = round(memory_get_peak_usage(true) / 1024 / 1024, 2);
            
            // Testează o căutare complexă
            $searchStart = microtime(true);
            $searchTest = DB::table('firma')->where('active', '1')->limit(10)->count();
            $searchTime = round((microtime(true) - $searchStart) * 1000, 2);
            
            return response()->json([
                'status' => 'healthy',
                'timestamp' => now()->toISOString(),
                'database' => [
                    'status' => $dbTest >= 0 ? 'ok' : 'error',
                    'response_time_ms' => $dbTime,
                    'search_time_ms' => $searchTime
                ],
                'cache' => [
                    'status' => $cacheGet === 'ok' ? 'ok' : 'error',
                    'response_time_ms' => $cacheTime
                ],
                'memory' => [
                    'current_mb' => $memoryUsage,
                    'peak_mb' => $memoryPeak,
                    'limit' => ini_get('memory_limit')
                ],
                'server' => [
                    'php_version' => phpversion(),
                    'laravel_version' => app()->version(),
                    'max_execution_time' => ini_get('max_execution_time')
                ],
                'performance' => [
                    'total_response_time_ms' => round((microtime(true) - $startTime) * 1000, 2)
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
                'timestamp' => now()->toISOString()
            ], 500);
        }
    }

    /**
     * Batch operations pentru administrare
     */
    public function batchUpdate(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'operation' => 'required|in:activate,deactivate,delete,update_judet',
                'firma_ids' => 'required|array|min:1|max:1000',
                'firma_ids.*' => 'integer|exists:firma,firma_id',
                'new_value' => 'nullable|string|max:50' // Pentru update operations
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Date invalide: ' . $validator->errors()->first()
                ], 400);
            }

            $operation = $request->get('operation');
            $firmaIds = $request->get('firma_ids');
            $newValue = $request->get('new_value');
            
            $affected = 0;
            
            DB::beginTransaction();
            
            try {
                switch ($operation) {
                    case 'activate':
                        $affected = DB::table('firma')
                            ->whereIn('firma_id', $firmaIds)
                            ->update(['active' => '1', 'updated_at' => now()]);
                        break;
                        
                    case 'deactivate':
                        $affected = DB::table('firma')
                            ->whereIn('firma_id', $firmaIds)
                            ->update(['active' => '0', 'updated_at' => now()]);
                        break;
                        
                    case 'delete':
                        // Soft delete - marchează ca inactiv în loc de ștergere
                        $affected = DB::table('firma')
                            ->whereIn('firma_id', $firmaIds)
                            ->update(['active' => '0', 'stare' => 'deleted', 'updated_at' => now()]);
                        break;
                        
                    case 'update_judet':
                        if ($newValue) {
                            $affected = DB::table('firma')
                                ->whereIn('firma_id', $firmaIds)
                                ->update(['judet' => strtoupper($newValue), 'updated_at' => now()]);
                        }
                        break;
                }
                
                DB::commit();
                
                // Log operația
                Log::info("Batch operation '{$operation}' aplicată la {$affected} firme de către user " . auth()->id());
                
                // Invalidează cache-ul după modificări
                $this->invalidateRelevantCache();
                
                return response()->json([
                    'success' => true,
                    'message' => "Operația '{$operation}' a fost aplicată la {$affected} firme",
                    'affected_count' => $affected
                ]);
                
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Eroare batch update: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Eroare la operația batch: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Analiza duplicate CUI-uri
     */
    public function findDuplicates()
    {
        try {
            $duplicates = DB::table('firma')
                ->select('cui', DB::raw('COUNT(*) as count'), DB::raw('GROUP_CONCAT(firma_id) as firma_ids'))
                ->where('cui', '!=', '')
                ->groupBy('cui')
                ->having('count', '>', 1)
                ->orderBy('count', 'desc')
                ->limit(100)
                ->get();

            return response()->json([
                'success' => true,
                'duplicates' => $duplicates,
                'total_duplicates' => $duplicates->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Eroare find duplicates: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Eroare la căutarea duplicatelor'
            ], 500);
        }
    }

    /**
     * Invalidează cache-ul relevant după modificări
     */
    private function invalidateRelevantCache()
    {
        $cacheKeys = [
            'dashboard_stats_enterprise',
            'advanced_stats_enterprise',
            'top_judete_filter'
        ];

        foreach ($cacheKeys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Validare și sanitizare filtre
     */
    private function validateAndSanitizeFilters(Request $request)
    {
        $filters = [];
        
        // Nume firmă - prefix search pentru index
        if ($request->filled('nume')) {
            $nume = trim($request->get('nume'));
            if (strlen($nume) >= 2) {
                $filters['nume'] = substr($nume, 0, 50);
            }
        }
        
        // CUI
        if ($request->filled('cui')) {
            $cui = preg_replace('/[^0-9]/', '', $request->get('cui'));
            if (strlen($cui) >= 2) {
                $filters['cui'] = $cui;
            }
        }
        
        // Județ
        if ($request->filled('judet')) {
            $filters['judet'] = strtoupper(substr(trim($request->get('judet')), 0, 10));
        }
        
        // Localitate
        if ($request->filled('localitate')) {
            $localitate = trim($request->get('localitate'));
            if (strlen($localitate) >= 2) {
                $filters['localitate'] = substr($localitate, 0, 30);
            }
        }
        
        // Status activ
        if ($request->has('active') && in_array($request->get('active'), ['0', '1'])) {
            $filters['active'] = $request->get('active');
        }
        
        // Cifra de afaceri
        if ($request->filled('cifra_min')) {
            $cifraMin = (int) $request->get('cifra_min');
            if ($cifraMin >= 0) {
                $filters['cifra_min'] = $cifraMin;
            }
        }
        
        if ($request->filled('cifra_max')) {
            $cifraMax = (int) $request->get('cifra_max');
            if ($cifraMax > 0) {
                $filters['cifra_max'] = $cifraMax;
            }
        }
        
        // Sortare
        $allowedSorts = ['nume', 'cui', 'judet', 'cifra_afaceri', 'updated_at'];
        if ($request->filled('sort_by') && in_array($request->get('sort_by'), $allowedSorts)) {
            $filters['sort_by'] = $request->get('sort_by');
        }
        
        if ($request->filled('sort_direction') && in_array($request->get('sort_direction'), ['asc', 'desc'])) {
            $filters['sort_direction'] = $request->get('sort_direction');
        }
        
        return $filters;
    }

    /**
     * Statistici goale pentru fallback
     */
    private function getEmptyStats()
    {
        return [
            'total_firme' => 0,
            'firme_active' => 0,
            'firme_inactive' => 0,
            'cu_email' => 0,
            'cu_telefon' => 0,
            'judete_total' => 0,
            'cifra_afaceri_totala' => 0,
            'rata_active' => 0
        ];
    }
}