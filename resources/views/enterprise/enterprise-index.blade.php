@extends('layouts.app')

@section('title', 'Enterprise - Lista Firme România')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Header cu Acțiuni -->
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Lista Firme Enterprise</h1>
            <p class="text-gray-600 mt-2">
                Găsite {{ number_format($firme->total()) }} firme
                @if(count($filters) > 0)
                    <span class="text-blue-600">(cu filtre aplicate)</span>
                @endif
            </p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3 mt-4 lg:mt-0">
            <a href="{{ route('enterprise.dashboard') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                </svg>
                Dashboard
            </a>
            
            <button onclick="showExportModal()" 
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export
            </button>

            @role('admin|superadmin')
            <button onclick="showBatchActionsModal()" 
                    class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Batch Actions
            </button>
            @endrole
        </div>
    </div>

    @if(isset($error))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ $error }}
        </div>
    @endif

    <!-- Filtre Avansate -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('enterprise.firme.index') }}" class="space-y-4">
            
            <!-- Prima linie de filtre -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Nume firmă -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nume Firmă</label>
                    <input type="text" name="nume" value="{{ $filters['nume'] ?? '' }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Ex: SC FIRMA SRL">
                </div>

                <!-- CUI -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CUI</label>
                    <input type="text" name="cui" value="{{ $filters['cui'] ?? '' }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Ex: 12345678">
                </div>

                <!-- Județ -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Județ</label>
                    <select name="judet" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Toate județele</option>
                        @foreach($topJudete as $judet)
                            <option value="{{ $judet->judet }}" {{ ($filters['judet'] ?? '') === $judet->judet ? 'selected' : '' }}>
                                {{ $judet->judet }} ({{ number_format($judet->total_firme) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Localitate -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Localitate</label>
                    <input type="text" name="localitate" value="{{ $filters['localitate'] ?? '' }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Ex: București">
                </div>
            </div>

            <!-- A doua linie de filtre -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="active" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Toate</option>
                        <option value="1" {{ ($filters['active'] ?? '') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ ($filters['active'] ?? '') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Cifra Afaceri Min -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CA Min (RON)</label>
                    <input type="number" name="cifra_min" value="{{ $filters['cifra_min'] ?? '' }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="0">
                </div>

                <!-- Cifra Afaceri Max -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CA Max (RON)</label>
                    <input type="number" name="cifra_max" value="{{ $filters['cifra_max'] ?? '' }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="∞">
                </div>

                <!-- Sortare -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sortează după</label>
                    <select name="sort_by" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="nume" {{ ($filters['sort_by'] ?? 'nume') === 'nume' ? 'selected' : '' }}>Nume</option>
                        <option value="cui" {{ ($filters['sort_by'] ?? '') === 'cui' ? 'selected' : '' }}>CUI</option>
                        <option value="judet" {{ ($filters['sort_by'] ?? '') === 'judet' ? 'selected' : '' }}>Județ</option>
                        <option value="cifra_afaceri" {{ ($filters['sort_by'] ?? '') === 'cifra_afaceri' ? 'selected' : '' }}>Cifra Afaceri</option>
                        <option value="updated_at" {{ ($filters['sort_by'] ?? '') === 'updated_at' ? 'selected' : '' }}>Data Update</option>
                    </select>
                </div>

                <!-- Direcție Sortare -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Direcție</label>
                    <select name="sort_direction" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="asc" {{ ($filters['sort_direction'] ?? 'asc') === 'asc' ? 'selected' : '' }}>Crescător</option>
                        <option value="desc" {{ ($filters['sort_direction'] ?? '') === 'desc' ? 'selected' : '' }}>Descrescător</option>
                    </select>
                </div>
            </div>

            <!-- Butoane -->
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Caută
                </button>
                
                <a href="{{ route('enterprise.firme.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset Filtre
                </a>
            </div>
        </form>
    </div>

    <!-- Rezultate -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        
        <!-- Header tabel -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                <h3 class="text-lg font-medium text-gray-900">
                    Rezultate: {{ number_format($firme->total()) }} firme
                </h3>
                
                <div class="flex items-center mt-2 sm:mt-0 space-x-4">
                    <!-- Items per page -->
                    <div class="flex items-center">
                        <label class="text-sm text-gray-700 mr-2">Per pagină:</label>
                        <select onchange="changePerPage(this.value)" class="border border-gray-300 rounded px-2 py-1 text-sm">
                            <option value="25" {{ request('per_page', 25) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>

                    @role('admin|superadmin')
                    <button onclick="toggleSelectAll()" class="text-sm text-blue-600 hover:text-blue-800">
                        Select All
                    </button>
                    @endrole
                </div>
            </div>
        </div>

        @if($firme->count() > 0)
            <!-- Tabel firme -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            @role('admin|superadmin')
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <input type="checkbox" id="selectAll" class="rounded border-gray-300">
                            </th>
                            @endrole
                            
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Firmă
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                CUI
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Locație
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Cifra Afaceri
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Contact
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Acțiuni
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($firme as $firma)
                        <tr class="hover:bg-gray-50">
                            @role('admin|superadmin')
                            <td class="px-6 py-4">
                                <input type="checkbox" class="firma-checkbox rounded border-gray-300" value="{{ $firma->firma_id }}">
                            </td>
                            @endrole
                            
                            <td class="px-6 py-4">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">
                                        <a href="{{ route('enterprise.firme.show', $firma->cui) }}" 
                                           class="hover:text-blue-600">
                                            {{ Str::limit($firma->nume, 50) }}
                                        </a>
                                    </div>
                                    @if($firma->activitate)
                                        <div class="text-sm text-gray-500">{{ Str::limit($firma->activitate, 60) }}</div>
                                    @endif
                                </div>
                            </td>
                            
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <code class="bg-gray-100 px-2 py-1 rounded">{{ $firma->cui }}</code>
                            </td>
                            
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div>{{ $firma->judet }}</div>
                                @if($firma->localitate)
                                    <div class="text-gray-500">{{ $firma->localitate }}</div>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($firma->cifra_afaceri > 0)
                                    <span class="font-medium">{{ number_format($firma->cifra_afaceri) }} RON</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4 text-sm">
                                <div class="space-y-1">
                                    @if($firma->email)
                                        <div class="flex items-center text-green-600">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            Email
                                        </div>
                                    @endif
                                    @if($firma->telefon)
                                        <div class="flex items-center text-blue-600">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            Telefon
                                        </div>
                                    @endif
                                    @if(!$firma->email && !$firma->telefon)
                                        <span class="text-gray-400">Fără contact</span>
                                    @endif
                                </div>
                            </td>
                            
                            <td class="px-6 py-4">
                                @if($firma->active === '1')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Activă
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Inactivă
                                    </span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4 text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('enterprise.firme.show', $firma->cui) }}" 
                                       class="text-blue-600 hover:text-blue-900">
                                        Vizualizează
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginare -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $firme->appends(request()->query())->links() }}
            </div>
        @else
            <!-- Mesaj când nu sunt rezultate -->
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Nu s-au găsit firme</h3>
                <p class="mt-1 text-sm text-gray-500">Încearcă să modifici filtrele de căutare.</p>
                <div class="mt-6">
                    <a href="{{ route('enterprise.firme.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        Reset Filtre
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal Export -->
<div id="exportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex justify-center items-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Export Date</h3>
            </div>
            <form action="{{ route('enterprise.export') }}" method="GET">
                @foreach($filters as $key => $value)
                    @if($value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Format</label>
                        <select name="format" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            <option value="csv">CSV</option>
                            <option value="excel">Excel</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Limită Înregistrări</label>
                        <select name="limit" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            <option value="1000">1,000 înregistrări</option>
                            <option value="5000">5,000 înregistrări</option>
                            <option value="10000">10,000 înregistrări</option>
                            <option value="25000">25,000 înregistrări</option>
                            <option value="50000">50,000 înregistrări</option>
                        </select>
                    </div>
                </div>
                
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button type="button" onclick="hideExportModal()" 
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                        Anulează
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-lg">
                        Descarcă
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@role('admin|superadmin')
<!-- Modal Batch Actions -->
<div id="batchModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex justify-center items-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Acțiuni Batch</h3>
            </div>
            <form id="batchForm">
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Acțiune</label>
                        <select name="action" id="batchAction" class="w-full border border-gray-300 rounded-lg px-3 py-2" onchange="toggleNewValueField()">
                            <option value="activate">Activează</option>
                            <option value="deactivate">Dezactivează</option>
                            <option value="update_judet">Actualizează Județ</option>
                            <option value="delete">Șterge (soft delete)</option>
                        </select>
                    </div>
                    
                    <div id="newValueField" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Județ Nou</label>
                        <input type="text" name="new_value" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Ex: BUCURESTI">
                    </div>
                    
                    <div class="text-sm text-gray-600">
                        <span id="selectedCount">0</span> firme selectate
                    </div>
                </div>
                
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button type="button" onclick="hideBatchModal()" 
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                        Anulează
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 rounded-lg">
                        Execută
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endrole

<script>
// Export Modal
function showExportModal() {
    document.getElementById('exportModal').classList.remove('hidden');
}

function hideExportModal() {
    document.getElementById('exportModal').classList.add('hidden');
}

// Per page change
function changePerPage(value) {
    const url = new URL(window.location);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', 1); // Reset to first page
    window.location.href = url.toString();
}

@role('admin|superadmin')
// Batch Actions
function showBatchActionsModal() {
    const checkedBoxes = document.querySelectorAll('.firma-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Selectează cel puțin o firmă pentru acțiuni batch.');
        return;
    }
    document.getElementById('selectedCount').textContent = checkedBoxes.length;
    document.getElementById('batchModal').classList.remove('hidden');
}

function hideBatchModal() {
    document.getElementById('batchModal').classList.add('hidden');
}

function toggleNewValueField() {
    const action = document.getElementById('batchAction').value;
    const field = document.getElementById('newValueField');
    
    if (action === 'update_judet') {
        field.classList.remove('hidden');
    } else {
        field.classList.add('hidden');
    }
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.firma-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateSelectedCount();
}

function updateSelectedCount() {
    const checkedBoxes = document.querySelectorAll('.firma-checkbox:checked');
    const count = checkedBoxes.length;
    
    // Update select all checkbox
    const selectAll = document.getElementById('selectAll');
    const allCheckboxes = document.querySelectorAll('.firma-checkbox');
    
    if (count === 0) {
        selectAll.indeterminate = false;
        selectAll.checked = false;
    } else if (count === allCheckboxes.length) {
        selectAll.indeterminate = false;
        selectAll.checked = true;
    } else {
        selectAll.indeterminate = true;
        selectAll.checked = false;
    }
}

// Batch form submission
document.getElementById('batchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const checkedBoxes = document.querySelectorAll('.firma-checkbox:checked');
    const firmaIds = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (firmaIds.length === 0) {
        alert('Selectează cel puțin o firmă.');
        return;
    }
    
    const formData = new FormData();
    formData.append('action', document.querySelector('[name="action"]').value);
    formData.append('firma_ids', JSON.stringify(firmaIds));
    
    const newValue = document.querySelector('[name="new_value"]').value;
    if (newValue) {
        formData.append('new_value', newValue);
    }
    
    // Add CSRF token
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    fetch('{{ route("enterprise.admin.batchUpdate") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Acțiunea a fost executată cu succes: ' + data.message);
            window.location.reload();
        } else {
            alert('Eroare: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('A apărut o eroare în timpul execuției.');
    });
    
    hideBatchModal();
});

// Add event listeners to checkboxes
document.addEventListener('DOMContentLoaded', function() {
    // Individual checkboxes
    document.querySelectorAll('.firma-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
    
    // Select all checkbox
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.firma-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });
    
    // Initial count update
    updateSelectedCount();
});
@endrole

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    const exportModal = document.getElementById('exportModal');
    const batchModal = document.getElementById('batchModal');
    
    if (e.target === exportModal) {
        hideExportModal();
    }
    
    @role('admin|superadmin')
    if (e.target === batchModal) {
        hideBatchModal();
    }
    @endrole
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideExportModal();
        @role('admin|superadmin')
        hideBatchModal();
        @endrole
    }
});
</script>
@endsection