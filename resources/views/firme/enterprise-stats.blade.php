@extends('layouts.app')

@section('title', 'Statistici Avansate - Enterprise')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Statistici Avansate</h1>
            <p class="text-gray-600 mt-2">Analiză detaliată a bazei de date cu firme românești</p>
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('enterprise.dashboard') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Înapoi la Dashboard
            </a>
            
            <a href="{{ route('enterprise.firme.index') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Vezi Firme
            </a>
        </div>
    </div>

    @if(isset($error))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ $error }}
        </div>
    @endif

    <!-- Statistici de Bază -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Firme</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($basicStats['total_firme'] ?? 0) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Firme Active</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($basicStats['firme_active'] ?? 0) }}</p>
                    <p class="text-sm text-green-600">{{ round(($basicStats['firme_active'] ?? 0) / max($basicStats['total_firme'] ?? 1, 1) * 100, 1) }}%</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Județe Acoperite</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $basicStats['judete_total'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500">din 42 total</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Cifra Afaceri Totală</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        {{ number_format(($basicStats['cifra_afaceri_totala'] ?? 0) / 1000000, 1) }}M RON
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Distribuție Cifra de Afaceri -->
        @if(isset($stats['distributie_ca']) && $stats['distributie_ca'])
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Distribuție Cifra de Afaceri</h3>
            
            @php
                $distributie = $stats['distributie_ca'];
                $total = ($distributie->sub_100k ?? 0) + ($distributie->intre_100k_500k ?? 0) + 
                        ($distributie->intre_500k_1m ?? 0) + ($distributie->peste_1m ?? 0);
            @endphp
            
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-400 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Sub 100k RON</span>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold text-gray-900">{{ number_format($distributie->sub_100k ?? 0) }}</div>
                        <div class="text-xs text-gray-500">{{ $total > 0 ? round(($distributie->sub_100k ?? 0) / $total * 100, 1) : 0 }}%</div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-yellow-400 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">100k - 500k RON</span>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold text-gray-900">{{ number_format($distributie->intre_100k_500k ?? 0) }}</div>
                        <div class="text-xs text-gray-500">{{ $total > 0 ? round(($distributie->intre_100k_500k ?? 0) / $total * 100, 1) : 0 }}%</div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-blue-400 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">500k - 1M RON</span>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold text-gray-900">{{ number_format($distributie->intre_500k_1m ?? 0) }}</div>
                        <div class="text-xs text-gray-500">{{ $total > 0 ? round(($distributie->intre_500k_1m ?? 0) / $total * 100, 1) : 0 }}%</div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-green-400 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Peste 1M RON</span>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold text-gray-900">{{ number_format($distributie->peste_1m ?? 0) }}</div>
                        <div class="text-xs text-gray-500">{{ $total > 0 ? round(($distributie->peste_1m ?? 0) / $total * 100, 1) : 0 }}%</div>
                    </div>
                </div>
            </div>

            <!-- Chart vizual simplu -->
            <div class="mt-6">
                <div class="flex h-4 bg-gray-200 rounded-full overflow-hidden">
                    @if($total > 0)
                        <div class="bg-red-400" style="width: {{ round(($distributie->sub_100k ?? 0) / $total * 100, 1) }}%"></div>
                        <div class="bg-yellow-400" style="width: {{ round(($distributie->intre_100k_500k ?? 0) / $total * 100, 1) }}%"></div>
                        <div class="bg-blue-400" style="width: {{ round(($distributie->intre_500k_1m ?? 0) / $total * 100, 1) }}%"></div>
                        <div class="bg-green-400" style="width: {{ round(($distributie->peste_1m ?? 0) / $total * 100, 1) }}%"></div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Top Activități -->
        @if(isset($topActivitati) && $topActivitati->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Domenii de Activitate</h3>
            
            <div class="space-y-3">
                @foreach($topActivitati->take(15) as $index => $activitate)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center flex-1 min-w-0">
                            <span class="w-6 h-6 bg-blue-100 text-blue-800 rounded-full flex items-center justify-center text-xs font-medium mr-3 flex-shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-sm font-medium text-gray-900 truncate" title="{{ $activitate->activitate }}">
                                {{ Str::limit($activitate->activitate, 40) }}
                            </span>
                        </div>
                        <div class="flex items-center ml-4">
                            <div class="w-20 bg-gray-200 rounded-full h-2 mr-3">
                                <div class="bg-blue-600 h-2 rounded-full" 
                                     style="width: {{ ($activitate->total_firme / $topActivitati->first()->total_firme) * 100 }}%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-600 min-w-0">{{ number_format($activitate->total_firme) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($topActivitati->count() > 15)
                <div class="mt-4 pt-4 border-t border-gray-200 text-center">
                    <span class="text-sm text-gray-500">
                        și încă {{ number_format($topActivitati->count() - 15) }} domenii...
                    </span>
                </div>
            @endif
        </div>
        @endif
    </div>

    <!-- Informații Suplimentare -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        
        <!-- Firme cu Contact -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-md font-semibold text-gray-900 mb-3">Informații de Contact</h4>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Cu Email:</span>
                    <span class="text-sm font-medium text-green-600">{{ number_format($basicStats['cu_email'] ?? 0) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Cu Telefon:</span>
                    <span class="text-sm font-medium text-blue-600">{{ number_format($basicStats['cu_telefon'] ?? 0) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Rata Contact:</span>
                    <span class="text-sm font-medium text-purple-600">
                        {{ round((($basicStats['cu_email'] ?? 0) + ($basicStats['cu_telefon'] ?? 0)) / max($basicStats['total_firme'] ?? 1, 1) * 100, 1) }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- Status Firme -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-md font-semibold text-gray-900 mb-3">Status Firme</h4>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Active:</span>
                    <span class="text-sm font-medium text-green-600">{{ number_format($basicStats['firme_active'] ?? 0) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Inactive:</span>
                    <span class="text-sm font-medium text-red-600">{{ number_format($basicStats['firme_inactive'] ?? 0) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Rata Activitate:</span>
                    <span class="text-sm font-medium text-blue-600">{{ $basicStats['rata_active'] ?? 0 }}%</span>
                </div>
            </div>
        </div>

        <!-- Acțiuni Rapide -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-md font-semibold text-gray-900 mb-3">Acțiuni Rapide</h4>
            <div class="space-y-3">
                <a href="{{ route('enterprise.firme.index', ['active' => '1']) }}" 
                   class="block w-full bg-green-600 hover:bg-green-700 text-white text-center px-4 py-2 rounded text-sm">
                    Vezi Firme Active
                </a>
                <a href="{{ route('enterprise.firme.index', ['cifra_min' => 1000000]) }}" 
                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-2 rounded text-sm">
                    Firme Mari (>1M)
                </a>
                <a href="{{ route('enterprise.export') }}" 
                   class="block w-full bg-purple-600 hover:bg-purple-700 text-white text-center px-4 py-2 rounded text-sm">
                    Export Date
                </a>
            </div>
        </div>
    </div>

    <!-- Footer Info -->
    <div class="mt-8 bg-gray-50 rounded-lg p-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center">
            <div>
                <p class="text-sm text-gray-600">
                    Ultima actualizare: {{ now()->format('d.m.Y H:i') }}
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    Datele sunt cache-uite pentru performanță optimă
                </p>
            </div>
            
            @role('admin|superadmin')
            <div class="mt-4 md:mt-0">
                <button onclick="refreshStats()" 
                        class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded text-sm">
                    Reîmprospătează Cache
                </button>
            </div>
            @endrole
        </div>
    </div>
</div>

@role('admin|superadmin')
<script>
function refreshStats() {
    if (confirm('Ești sigur că vrei să reîmprospătezi cache-ul? Operațiunea poate dura câteva secunde.')) {
        fetch('{{ route("enterprise.admin.clearCache") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cache-ul a fost curățat cu succes! Reîmprospătează pagina.');
                window.location.reload();
            } else {
                alert('Eroare la curățarea cache-ului: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('A apărut o eroare la curățarea cache-ului.');
        });
    }
}
</script>
@endrole
@endsection