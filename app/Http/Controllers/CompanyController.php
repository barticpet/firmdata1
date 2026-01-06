<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{
    /**
     * Display a listing of the companies.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Company::query();

            // Filtrare după denumire
            if ($request->has('denumire')) {
                $query->where('denumire', 'like', '%' . $request->denumire . '%');
            }

            // Filtrare după CUI
            if ($request->has('cui')) {
                $query->where('cui', 'like', '%' . $request->cui . '%');
            }

            // Filtrare după stare
            if ($request->has('stare')) {
                $query->where('stare', $request->stare);
            }

            // Filtrare după județ
            if ($request->has('adr_judet')) {
                $query->where('adr_judet', 'like', '%' . $request->adr_judet . '%');
            }

            // Filtrare după localitate
            if ($request->has('adr_localitate')) {
                $query->where('adr_localitate', 'like', '%' . $request->adr_localitate . '%');
            }

            // Sortare
            $sortField = $request->get('sort_field', 'denumire');
            $sortDirection = $request->get('sort_direction', 'asc');
            $query->orderBy($sortField, $sortDirection);

            // Paginare
            $perPage = $request->get('per_page', 15);
            $companies = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $companies->items(),
                'pagination' => [
                    'current_page' => $companies->currentPage(),
                    'last_page' => $companies->lastPage(),
                    'per_page' => $companies->perPage(),
                    'total' => $companies->total(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare la preluarea listei de companii',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search company by CUI.
     */
    public function searchByCui(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'cui' => 'required|string|max:20'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Date de intrare invalide',
                    'errors' => $validator->errors()
                ], 422);
            }

            $cui = $request->input('cui');
            $company = Company::byCui($cui)->first();

            if ($company) {
                return response()->json([
                    'success' => true,
                    'company' => $company,
                    'adresa_completa' => $company->adresa_completa,
                    'is_active' => $company->isActive()
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Compania nu a fost găsită în baza de date'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare la căutarea companiei',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search companies by name.
     */
    public function searchByDenumire(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'denumire' => 'required|string|min:2|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Denumirea trebuie să aibă între 2 și 255 de caractere',
                    'errors' => $validator->errors()
                ], 422);
            }

            $denumire = $request->input('denumire');
            $companies = Company::byDenumire($denumire)
                ->orderBy('denumire')
                ->limit(50)
                ->get();

            return response()->json([
                'success' => true,
                'count' => $companies->count(),
                'companies' => $companies
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare la căutarea companiilor',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created company.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'denumire' => 'required|string|max:255',
                'cui' => 'required|string|max:20|unique:companies,cui',
                'cod_inmatriculare' => 'nullable|string|max:50',
                'stare' => 'nullable|string|max:100',
                'data_inmatriculare' => 'nullable|date',
                'euid' => 'nullable|string|max:100',
                'forma_juridica' => 'nullable|string|max:100',
                'adr_tara' => 'nullable|string|max:100',
                'adr_judet' => 'nullable|string|max:100',
                'adr_localitate' => 'nullable|string|max:100',
                'adr_den_strada' => 'nullable|string|max:255',
                'adr_nr_strada' => 'nullable|string|max:20',
                'adr_bloc' => 'nullable|string|max:20',
                'adr_scara' => 'nullable|string|max:20',
                'adr_etaj' => 'nullable|string|max:20',
                'adr_apartament' => 'nullable|string|max:20',
                'adr_cod_postal' => 'nullable|string|max:10',
                'adr_sector' => 'nullable|string|max:10',
                'adr_completare' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Date de intrare invalide',
                    'errors' => $validator->errors()
                ], 422);
            }

            $company = Company::create($validator->validated());

            return response()->json([
                'success' => true,
                'message' => 'Companie creată cu succes',
                'company' => $company
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare la crearea companiei',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified company.
     */
    public function show($id): JsonResponse
    {
        try {
            $company = Company::find($id);

            if (!$company) {
                return response()->json([
                    'success' => false,
                    'message' => 'Compania nu a fost găsită'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'company' => $company,
                'adresa_completa' => $company->adresa_completa,
                'is_active' => $company->isActive()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare la preluarea companiei',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified company.
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $company = Company::find($id);

            if (!$company) {
                return response()->json([
                    'success' => false,
                    'message' => 'Compania nu a fost găsită'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'denumire' => 'sometimes|required|string|max:255',
                'cui' => 'sometimes|required|string|max:20|unique:companies,cui,' . $id,
                'cod_inmatriculare' => 'nullable|string|max:50',
                'stare' => 'nullable|string|max:100',
                'data_inmatriculare' => 'nullable|date',
                'euid' => 'nullable|string|max:100',
                'forma_juridica' => 'nullable|string|max:100',
                'adr_tara' => 'nullable|string|max:100',
                'adr_judet' => 'nullable|string|max:100',
                'adr_localitate' => 'nullable|string|max:100',
                'adr_den_strada' => 'nullable|string|max:255',
                'adr_nr_strada' => 'nullable|string|max:20',
                'adr_bloc' => 'nullable|string|max:20',
                'adr_scara' => 'nullable|string|max:20',
                'adr_etaj' => 'nullable|string|max:20',
                'adr_apartament' => 'nullable|string|max:20',
                'adr_cod_postal' => 'nullable|string|max:10',
                'adr_sector' => 'nullable|string|max:10',
                'adr_completare' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Date de intrare invalide',
                    'errors' => $validator->errors()
                ], 422);
            }

            $company->update($validator->validated());

            return response()->json([
                'success' => true,
                'message' => 'Companie actualizată cu succes',
                'company' => $company
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare la actualizarea companiei',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified company.
     */
    public function destroy($id): JsonResponse
    {
        try {
            $company = Company::find($id);

            if (!$company) {
                return response()->json([
                    'success' => false,
                    'message' => 'Compania nu a fost găsită'
                ], 404);
            }

            $company->delete();

            return response()->json([
                'success' => true,
                'message' => 'Companie ștearsă cu succes'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare la ștergerea companiei',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk import companies from CSV/array data.
     */
    public function bulkImport(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'companies' => 'required|array',
                'companies.*.denumire' => 'required|string|max:255',
                'companies.*.cui' => 'required|string|max:20',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Date de intrare invalide',
                    'errors' => $validator->errors()
                ], 422);
            }

            $imported = 0;
            $errors = [];

            foreach ($request->companies as $index => $companyData) {
                try {
                    // Verifică dacă compania există deja
                    $existingCompany = Company::where('cui', $companyData['cui'])->first();
                    
                    if ($existingCompany) {
                        $errors[] = "Randul {$index}: Compania cu CUI {$companyData['cui']} există deja";
                        continue;
                    }

                    Company::create($companyData);
                    $imported++;

                } catch (\Exception $e) {
                    $errors[] = "Randul {$index}: " . $e->getMessage();
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Import completat',
                'imported' => $imported,
                'errors' => $errors,
                'total_processed' => count($request->companies)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare la importul în masă',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get company statistics.
     */
    public function statistics(): JsonResponse
    {
        try {
            $totalCompanies = Company::count();
            $activeCompanies = Company::where('stare', 'like', '%activ%')->count();
            $companiesByCounty = Company::select('adr_judet', \DB::raw('count(*) as count'))
                ->whereNotNull('adr_judet')
                ->groupBy('adr_judet')
                ->orderBy('count', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'statistics' => [
                    'total_companies' => $totalCompanies,
                    'active_companies' => $activeCompanies,
                    'inactive_companies' => $totalCompanies - $activeCompanies,
                    'companies_by_county' => $companiesByCounty
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Eroare la preluarea statisticilor',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}