<?php

namespace App\Http\Controllers;

use App\Services\FirmaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class FirmaController extends Controller
{
    protected $firmaService;

    public function __construct(FirmaService $firmaService)
    {
        $this->firmaService = $firmaService;
    }

    /**
     * Afișează lista firmelor (pagină web)
     */
    public function index(Request $request)
    {
        $filters = $request->only(['nume', 'judet', 'cui', 'active', 'localitate', 'sort_by', 'sort_direction']);
        $perPage = $request->get('per_page', 25);
        
        $firme = $this->firmaService->getFirme($filters, $perPage);
        $statistici = $this->firmaService->getStatistici();
        $topJudete = $this->firmaService->getTopJudete(10);

        return view('firme.index', compact('firme', 'statistici', 'topJudete', 'filters'));
    }

    /**
     * API - Lista firmelor (JSON)
     */
    public function getFirme(Request $request)
    {
        $filters = $request->only(['nume', 'judet', 'cui', 'active', 'localitate', 'sort_by', 'sort_direction']);
        $perPage = $request->get('per_page', 25);
        
        $firme = $this->firmaService->getFirme($filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => $firme->items(),
            'pagination' => [
                'current_page' => $firme->currentPage(),
                'total' => $firme->total(),
                'per_page' => $firme->perPage(),
                'last_page' => $firme->lastPage()
            ]
        ]);
    }

    /**
     * Detalii firmă după CUI
     */
    public function show($cui)
    {
        $firma = $this->firmaService->findByCUI($cui);
        
        if (!$firma) {
            if (request()->expectsJson()) {
                return response()->json(['error' => 'Firma nu a fost găsită'], 404);
            }
            return redirect()->back()->with('error', 'Firma cu CUI-ul ' . $cui . ' nu a fost găsită');
        }

        // Obține datele financiare și evoluția
        $dateFinanciare = $this->firmaService->getDateFinanciare($firma->firma_id);
        $evolutie = $this->firmaService->getEvolutieFinanciara($firma->firma_id);
        $firmeSimilare = $this->firmaService->getFirmeSimilare($firma->activitate, 5);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'firma' => $firma,
                    'date_financiare' => $dateFinanciare,
                    'evolutie' => $evolutie,
                    'firme_similare' => $firmeSimilare
                ]
            ]);
        }

        return view('firme.show', compact('firma', 'dateFinanciare', 'evolutie', 'firmeSimilare'));
    }

    /**
     * Căutare firmă după CUI (API)
     */
    public function getByCUI($cui)
    {
        $firma = $this->firmaService->findByCUI($cui);
        
        if ($firma) {
            return response()->json([
                'success' => true,
                'data' => $firma
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Firma cu CUI-ul ' . $cui . ' nu a fost găsită'
        ], 404);
    }

    /**
     * Statistici generale
     */
    public function getStatistici()
    {
        $statistici = $this->firmaService->getStatistici();
        return response()->json($statistici);
    }

    /**
     * Top firme după cifra de afaceri
     */
    public function getTopFirme(Request $request)
    {
        $limit = $request->get('limit', 10);
        $topFirme = $this->firmaService->getTopFirmeByCA($limit);
        
        return response()->json([
            'success' => true,
            'data' => $topFirme
        ]);
    }

    /**
     * Top județe după numărul de firme
     */
    public function getTopJudete(Request $request)
    {
        $limit = $request->get('limit', 10);
        $topJudete = $this->firmaService->getTopJudete($limit);
        
        return response()->json([
            'success' => true,
            'data' => $topJudete
        ]);
    }

    /**
     * Date financiare pentru o firmă
     */
    public function getDateFinanciare($firmaId, Request $request)
    {
        $an = $request->get('an');
        $dateFinanciare = $this->firmaService->getDateFinanciare($firmaId, $an);
        
        return response()->json([
            'success' => true,
            'data' => $dateFinanciare
        ]);
    }

    /**
     * Evoluția financiară a unei firme
     */
    public function getEvolutieFinanciara($firmaId)
    {
        $evolutie = $this->firmaService->getEvolutieFinanciara($firmaId);
        
        return response()->json([
            'success' => true,
            'data' => $evolutie
        ]);
    }

    /**
     * Căutare avansată
     */
    public function search(Request $request)
    {
        $request->validate([
            'term' => 'required|string|min:2',
            'type' => 'in:nume,cui,activitate,contact'
        ]);

        $term = $request->get('term');
        $type = $request->get('type', 'nume');

        $filters = [$type => $term];
        $firme = $this->firmaService->getFirme($filters, 20);

        return response()->json([
            'success' => true,
            'data' => $firme->items(),
            'total' => $firme->total()
        ]);
    }

    /**
     * Export CSV
     */
    public function exportCsv(Request $request)
    {
        $filters = $request->only(['nume', 'judet', 'cui', 'active', 'localitate']);
        $csvData = $this->firmaService->exportToCsv($filters);

        $filename = 'firme_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            
            // BOM pentru UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Dashboard cu statistici
     */
    public function dashboard()
    {
        $statistici = $this->firmaService->getStatistici();
        $topFirme = $this->firmaService->getTopFirmeByCA(10);
        $topJudete = $this->firmaService->getTopJudete(10);

        return view('firme.dashboard', compact('statistici', 'topFirme', 'topJudete'));
    }

    /**
     * Testează conexiunea
     */
    public function testConnection()
    {
        $result = $this->firmaService->testConnection();
        return response()->json($result);
    }
}