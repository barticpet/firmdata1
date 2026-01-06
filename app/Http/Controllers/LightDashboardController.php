<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class LightDashboardController extends Controller
{
    /**
     * Dashboard principal - se încarcă instant fără date
     */
    public function dashboard()
    {
        // Nu încarcă nimic la început - totul se încarcă la cerere via AJAX
        return view('firme.dashboard-light');
    }

    /**
     * Statistici ușoare - doar COUNT-uri simple
     */
    public function getStatsLight()
    {
        try {
            // Cache pentru 5 minute pentru a evita query-urile repetate
            $stats = Cache::remember('stats_light', 300, function () {
                $totalFirme = DB::table('firma')->count();
                $firmeActive = DB::table('firma')->where('active', '1')->count();
                $judeteTotal = DB::table('firma')->distinct('judet')->count('judet');
                $firmeContact = DB::table('firma')
                    ->where(function($query) {
                        $query->where('telefon', '!=', '')
                              ->orWhere('email', '!=', '');
                    })
                    ->count();

                return [
                    'total_firme' => $totalFirme,
                    'firme_active' => $firmeActive,
                    'judete_total' => $judeteTotal,
                    'firme_cu_contact' => $firmeContact
                ];
            });

            return response()->json($stats);

        } catch (\Exception $e) {
            return response()->json([
                'total_firme' => 0,
                'firme_active' => 0,
                'judete_total' => 0,
                'firme_cu_contact' => 0,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sample de firme - doar 5 firme pentru preview
     */
    public function getSampleFirme()
    {
        try {
            $firme = DB::table('firma')
                ->select('firma_id', 'nume', 'cui', 'judet', 'localitate', 'telefon')
                ->limit(10)
                ->get();

            $totalFirme = DB::table('firma')->count();

            return response()->json([
                'success' => true,
                'firme' => $firme,
                'total_firme' => $totalFirme
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Top 10 județe - cu cache
     */
    public function getTopJudeteLight()
    {
        try {
            $data = Cache::remember('top_judete_light', 300, function () {
                $judete = DB::table('firma')
                    ->select('judet', DB::raw('COUNT(*) as total'))
                    ->where('judet', '!=', '')
                    ->groupBy('judet')
                    ->orderBy('total', 'desc')
                    ->limit(10)
                    ->get();

                $totalFirme = DB::table('firma')->count();

                return [
                    'judete' => $judete,
                    'total_firme' => $totalFirme
                ];
            });

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json([
                'judete' => [],
                'total_firme' => 0,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test foarte simplu de conexiune
     */
    public function testConnection()
    {
        try {
            $count = DB::table('firma')->limit(1)->count();
            
            return response()->json([
                'success' => true,
                'message' => 'Conexiunea funcționează perfect!',
                'test_result' => $count
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare conexiune: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lista simplă de firme - rapid
     */
    public function simpleFirme()
    {
        try {
            $firme = DB::table('firma')
                ->select('firma_id', 'nume', 'cui', 'judet', 'localitate', 'telefon', 'email', 'active')
                ->limit(50) // Doar 50 pentru a fi rapid
                ->orderBy('nume')
                ->get();

            $totalFirme = DB::table('firma')->count();

            return view('firme.simple-list', compact('firme', 'totalFirme'));

        } catch (\Exception $e) {
            return view('firme.simple-list', [
                'firme' => collect([]),
                'totalFirme' => 0,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Căutare rapidă după nume
     */
    public function quickSearch(Request $request)
    {
        try {
            $term = $request->get('term', '');
            
            if (strlen($term) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Termenul de căutare trebuie să aibă cel puțin 2 caractere'
                ]);
            }

            $firme = DB::table('firma')
                ->select('firma_id', 'nume', 'cui', 'judet', 'localitate')
                ->where('nume', 'LIKE', "%{$term}%")
                ->limit(20)
                ->get();

            return response()->json([
                'success' => true,
                'firme' => $firme,
                'count' => $firme->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}