@extends('layouts.app')

@section('title', 'Enterprise Dashboard - Firme România')

@section('content')
<div class="container mx-auto px-4 py-6">
    
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Enterprise Dashboard</h1>
            <p class="text-gray-600 mt-2">Gestionare avansată pentru {{ number_format($stats['total_firme']) }} firme românești</p>
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('enterprise.firme.index') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Căutare Firme
            </a>
            
            <a href="{{ route('enterprise.export') }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Date
            </a>
        </div>
    </div>

    @if(isset($error))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ $error }}
        </div>
    @endif

    <!-- Statistici Principale -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Total Firme -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Firme</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_firme']) }}</p>
                </div>
            </div>
        </div>

        <!-- Firme Active -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Firme Active</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['firme_active']) }}</p>
                    <p class="text-sm text-green-600">{{ $stats['rata_active'] }}% din total</p>
                </div>
            </div>
        </div>

        <!-- Cu Contact -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Cu Email</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['cu_email']) }}</p>
                    <p class="text-sm text-blue-600">{{ number_format($stats['cu_telefon']) }} cu telefon</p>
                </div>
            </div>
        </div>

        <!-- Cifra de Afaceri -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Cifra Afaceri Totală</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['cifra_afaceri_totala'] / 1000000, 1) }}M RON</p>
                    <p class="text-sm text-gray-500">{{ $stats['judete_total'] }} județe</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Județe -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Top Județe Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Județe după Numărul de Firme</h3>
            
            @if($topJudete->count() > 0)
                <div class="space-y-3">
                    @foreach($topJudete->take(10) as $index => $judet)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <span class="w-6 h-6 bg-blue-100 text-blue-800 rounded-full flex items-center justify-center text-sm font-medium mr-3">
                                    {{ $index + 1 }}
                                </span>
                                <span class="font-medium text-gray-900">{{ $judet->judet }}</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                    <div class="bg-blue-600 h-2 rounded-full" 
                                         style="width: {{ ($judet->total_firme / $topJudete->first()->total_firme) * 100 }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-600">{{ number_format($judet->total_firme) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Nu sunt date disponibile</p>
            @endif
        </div>

        <!-- Acțiuni Rapide -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Acțiuni Rapide</h3>
            
            <div class="space-y-4">
                <!-- Căutare Rapidă -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Căutare Rapidă</label>
                    <div class="relative">
                        <input type="text" 
                               id="quickSearch" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Nume firmă sau CUI...">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div id="searchResults" class="mt-2 hidden"></div>
                </div>

                <!-- Link-uri Rapide -->
                <div class="border-t pt-4">
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Link-uri Utile</h4>
                    <div class="space-y-2">
                        <a href="{{ route('enterprise.firme.index', ['active' => '1']) }}" 
                           class="block text-blue-600 hover:text-blue-800 text-sm">
                            → Firme Active ({{ number_format($stats['firme_active']) }})
                        </a>
                        <a href="{{ route('enterprise.firme.index', ['cifra_min' => 1000000]) }}" 
                           class="block text-blue-600 hover:text-blue-800 text-sm">
                            → Firme Mari (>1M RON)
                        </a>
                        <a href="{{ route('enterprise.statistici') }}" 
                           class="block text-blue-600 hover:text-blue-800 text-sm">
                            → Statistici Avansate
                        </a>
                        
                        @role('admin|superadmin')
                        <a href="{{ route('enterprise.admin.duplicates') }}" 
                           class="block text-orange-600 hover:text-orange-800 text-sm">
                            → Analiză Duplicate
                        </a>
                        @endrole
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript pentru căutare rapidă -->
<script>
// Setează URL-urile de bază pentru JavaScript
const ENTERPRISE_URLS = {
    quickSearch: '{{ route("enterprise.api.quickSearch") }}',
    firmaShow: '{{ route("enterprise.firme.index") }}/firme/'
};

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('quickSearch');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;

    searchInput.addEventListener('input', function() {
        const term = this.value.trim();
        
        clearTimeout(searchTimeout);
        
        if (term.length < 2) {
            searchResults.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch(`${ENTERPRISE_URLS.quickSearch}?term=${encodeURIComponent(term)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.results.length > 0) {
                        let html = '<div class="bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">';
                        
                        data.results.forEach(firma => {
                            html += `
                                <a href="${ENTERPRISE_URLS.firmaShow}${firma.cui}" 
                                   class="block px-4 py-2 hover:bg-gray-50 border-b border-gray-100 last:border-b-0">
                                    <div class="font-medium text-gray-900">${firma.nume}</div>
                                    <div class="text-sm text-gray-600">CUI: ${firma.cui} • ${firma.judet} - ${firma.localitate}</div>
                                </a>
                            `;
                        });
                        
                        html += '</div>';
                        searchResults.innerHTML = html;
                        searchResults.classList.remove('hidden');
                    } else {
                        searchResults.innerHTML = '<div class="bg-white border border-gray-300 rounded-lg shadow-lg p-4 text-gray-500">Nu s-au găsit rezultate</div>';
                        searchResults.classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Eroare căutare:', error);
                    searchResults.classList.add('hidden');
                });
        }, 300);
    });
    });

    // Ascunde rezultatele când se face click în afara lor
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });
});
</script>
@endsection