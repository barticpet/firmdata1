<?php

namespace App\Services;

use App\Models\Firma;
use App\Models\FirmaFinanciar;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Exception;

class FirmaService
{
    /**
     * Obține lista firmelor cu paginare și filtrare
     */
    public function getFirme($filters = [], $perPage = 25)
    {
        try {
            $query = Firma::with('dateFinanciare');

            // Aplicare filtre
            if (isset($filters['nume']) && !empty($filters['nume'])) {
                $query->searchByName($filters['nume']);
            }

            if (isset($filters['judet']) && !empty($filters['judet'])) {
                $query->byJudet($filters['judet']);
            }

            if (isset($filters['cui']) && !empty($filters['cui'])) {
                $query->where('cui', 'LIKE', "%{$filters['cui']}%");
            }

            if (isset($filters['active'])) {
                $query->where('active', $filters['active']);
            }

            if (isset($filters['localitate']) && !empty($filters['localitate'])) {
                $query->where('localitate', 'LIKE', "%{$filters['localitate']}%");
            }

            // Sortare
            $sortBy = $filters['sort_by'] ?? 'nume';
            $sortDirection = $filters['sort_direction'] ?? 'asc';
            $query->orderBy($sortBy, $sortDirection);

            return $query->paginate($perPage);

        } catch (Exception $e) {
            \Log::error('Eroare la obținerea firmelor: ' . $e->getMessage());
            return new LengthAwarePaginator([], 0, $perPage);
        }
    }

    /**
     * Caută firme după CUI
     */
    public function findByCUI($cui)
    {
        try {
            return Firma::with('dateFinanciare')
                ->where('cui', $cui)
                ->first();
        } catch (Exception $e) {
            \Log::error('Eroare la căutarea după CUI: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Obține statistici generale
     */
    public function getStatistici()
    {
        try {
            return [
                'total_firme' => Firma::count(),
                'firme_active' => Firma::active()->count(),
                'firme_inactive' => Firma::where('active', '0')->count(),
                'judete_total' => Firma::distinct('judet')->count(),
                'firme_cu_email' => Firma::where('email', '!=', '')->count(),
                'firme_cu_telefon' => Firma::where('telefon', '!=', '')->count(),
                'cifra_afaceri_totala' => Firma::sum('cifra_afaceri'),
                'top_judete' => $this->getTopJudete(5)
            ];
        } catch (Exception $e) {
            \Log::error('Eroare la calcularea statisticilor: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obține top județe după numărul de firme
     */
    public function getTopJudete($limit = 10)
    {
        try {
            return Firma::select('judet', DB::raw('COUNT(*) as total'))
                ->groupBy('judet')
                ->orderBy('total', 'desc')
                ->limit($limit)
                ->get();
        } catch (Exception $e) {
            \Log::error('Eroare la obținerea top județe: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Obține firme cu cele mai mari cifre de afaceri
     */
    public function getTopFirmeByCA($limit = 10)
    {
        try {
            return Firma::select('nume', 'judet', 'cifra_afaceri', 'cui')
                ->where('cifra_afaceri', '>', 0)
                ->orderBy('cifra_afaceri', 'desc')
                ->limit($limit)
                ->get();
        } catch (Exception $e) {
            \Log::error('Eroare la obținerea top firme: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Obține date financiare pentru o firmă
     */
    public function getDateFinanciare($firmaId, $an = null)
    {
        try {
            $query = FirmaFinanciar::where('firma_id', $firmaId);
            
            if ($an) {
                $query->where('an', $an);
            }
            
            return $query->orderBy('an', 'desc')->get();
        } catch (Exception $e) {
            \Log::error('Eroare la obținerea datelor financiare: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Analizează evoluția financiară a unei firme
     */
    public function getEvolutieFinanciara($firmaId)
    {
        try {
            $data = FirmaFinanciar::where('firma_id', $firmaId)
                ->orderBy('an', 'asc')
                ->get();

            $evolutie = [];
            foreach ($data as $year) {
                $evolutie[] = [
                    'an' => $year->an,
                    'cifra_afaceri' => $year->cifra_af,
                    'profit_net' => $year->profit_net,
                    'nr_angajati' => $year->nr_angajati,
                    'marja_profit' => $year->profit_margin
                ];
            }

            return $evolutie;
        } catch (Exception $e) {
            \Log::error('Eroare la analiza evoluției: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Caută firme similare după activitate
     */
    public function getFirmeSimilare($activitate, $limit = 10)
    {
        try {
            return Firma::where('activitate', 'LIKE', "%{$activitate}%")
                ->select('nume', 'judet', 'localitate', 'cui', 'cifra_afaceri')
                ->orderBy('cifra_afaceri', 'desc')
                ->limit($limit)
                ->get();
        } catch (Exception $e) {
            \Log::error('Eroare la căutarea firmelor similare: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Export date în CSV
     */
    public function exportToCsv($filters = [])
    {
        try {
            $firme = $this->getFirme($filters, 1000); // Limită pentru export
            
            $csvData = [];
            $csvData[] = [
                'ID', 'Nume', 'CUI', 'Județ', 'Localitate', 'Activitate',
                'Cifra Afaceri', 'Contact', 'Telefon', 'Email', 'Status'
            ];

            foreach ($firme as $firma) {
                $csvData[] = [
                    $firma->firma_id,
                    $firma->nume,
                    $firma->cui,
                    $firma->judet,
                    $firma->localitate,
                    $firma->activitate,
                    $firma->cifra_afaceri,
                    $firma->nume_contact,
                    $firma->telefon,
                    $firma->email,
                    $firma->isActive() ? 'Activ' : 'Inactiv'
                ];
            }

            return $csvData;
        } catch (Exception $e) {
            \Log::error('Eroare la export CSV: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Testează conexiunea la baza de date
     */
    public function testConnection()
    {
        try {
            $count = Firma::count();
            return [
                'status' => 'success',
                'message' => "Conexiune OK. Total firme: {$count}",
                'data' => [
                    'total_firme' => $count,
                    'database' => config('database.connections.external_mysql.database'),
                    'host' => config('database.connections.external_mysql.host')
                ]
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Eroare conexiune: ' . $e->getMessage()
            ];
        }
    }
}
