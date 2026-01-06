@extends('layouts.app')

@section('title', $firma->nume . ' - Detalii Firmă')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('enterprise.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <a href="{{ route('enterprise.firme.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Firme</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ Str::limit($firma->nume, 30) }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Header cu Informații Principale -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start">
            <div class="flex-1">
                <div class="flex items-center mb-4">
                    <h1 class="text-3xl font-bold text-gray-900 mr-4">{{ $firma->nume }}</h1>
                    
                    @if($firma->active === '1')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Activă
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/>
                            </svg>
                            Inactivă
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-gray-600">CUI:</span>
                        <code class="bg-gray-100 px-2 py-1 rounded ml-2">RO{{ $firma->cui }}</code>
                    </div>
                    
                    <div>
                        <span class="font-medium text-gray-600">Locație:</span>
                        <span class="ml-2">{{ $firma->judet }}{{ $firma->localitate ? ', ' . $firma->localitate : '' }}</span>
                    </div>
                    
                    @if($firma->activitate)
                    <div class="md:col-span-2">
                        <span class="font-medium text-gray-600">Activitate:</span>
                        <span class="ml-2">{{ $firma->activitate }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-4 lg:mt-0">
                <a href="{{ route('enterprise.firme.index') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Înapoi la Lista
                </a>
                
                @if($firma->email || $firma->telefon || $firma->web)
                <div class="flex gap-2">
                    @if($firma->email)
                    <a href="mailto:{{ $firma->email }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg flex items-center"
                       title="Trimite email">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </a>
                    @endif
                    
                    @if($firma->telefon)
                    <a href="tel:{{ $firma->telefon }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg flex items-center"
                       title="Sună">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </a>
                    @endif
                    
                    @if($firma->web)
                    <a href="{{ $firma->web }}" target="_blank" 
                       class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded-lg flex items-center"
                       title="Vizitează website">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"/>
                        </svg>
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Coloana Principală -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Informații Detaliate -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informații Generale</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($firma->adresa)
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-600">Adresă</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $firma->adresa }}</dd>
                    </div>
                    @endif
                    
                    @if($firma->nume_contact)
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Persoană Contact</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $firma->nume_contact }}</dd>
                    </div>
                    @endif
                    
                    @if($firma->retea_contact)
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Rețea Contact</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $firma->retea_contact }}</dd>
                    </div>
                    @endif
                    
                    @if($firma->cifra_afaceri > 0)
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Cifra de Afaceri</dt>
                        <dd class="mt-1 text-lg font-semibold text-green-600">
                            {{ number_format($firma->cifra_afaceri) }} RON
                        </dd>
                    </div>
                    @endif
                    
                    @if($firma->updated_at)
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Ultima Actualizare</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ \Carbon\Carbon::parse($firma->updated_at)->format('d.m.Y H:i') }}
                        </dd>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Date Financiare -->
            @if(isset($date_financiare) && $date_financiare->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Evoluție Financiară</h3>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-2 text-sm font-medium text-gray-600">An</th>
                                <th class="text-right py-2 text-sm font-medium text-gray-600">Cifra Afaceri</th>
                                <th class="text-right py-2 text-sm font-medium text-gray-600">Profit Net</th>
                                <th class="text-right py-2 text-sm font-medium text-gray-600">Datorii</th>
                                <th class="text-right py-2 text-sm font-medium text-gray-600">Nr. Angajați</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($date_financiare as $data)
                            <tr>
                                <td class="py-2 text-sm font-medium text-gray-900">{{ $data->an }}</td>
                                <td class="py-2 text-sm text-right text-gray-900">
                                    {{ $data->cifra_af ? number_format($data->cifra_af) . ' RON' : '-' }}
                                </td>
                                <td class="py-2 text-sm text-right {{ $data->profit_net >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $data->profit_net ? number_format($data->profit_net, 2) . ' RON' : '-' }}
                                </td>
                                <td class="py-2 text-sm text-right text-gray-900">
                                    {{ $data->datorie ? number_format($data->datorie) . ' RON' : '-' }}
                                </td>
                                <td class="py-2 text-sm text-right text-gray-900">
                                    {{ $data->nr_angajati ?? '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Informații Contact Extinse -->
            @if($firma->email || $firma->telefon || $firma->mobil || $firma->mobil2)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informații Contact</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($firma->email)
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <div class="text-sm font-medium text-gray-600">Email</div>
                            <a href="mailto:{{ $firma->email }}" class="text-blue-600 hover:text-blue-800">{{ $firma->email }}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($firma->telefon)
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <div>
                            <div class="text-sm font-medium text-gray-600">Telefon</div>
                            <a href="tel:{{ $firma->telefon }}" class="text-green-600 hover:text-green-800">{{ $firma->telefon }}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($firma->mobil)
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <div class="text-sm font-medium text-gray-600">Mobil</div>
                            <a href="tel:{{ $firma->mobil }}" class="text-purple-600 hover:text-purple-800">{{ $firma->mobil }}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($firma->mobil2)
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <div class="text-sm font-medium text-gray-600">Mobil 2</div>
                            <a href="tel:{{ $firma->mobil2 }}" class="text-purple-600 hover:text-purple-800">{{ $firma->mobil2 }}</a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Quick Stats -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistici Rapide</h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Status</span>
                        <span class="text-sm font-medium {{ $firma->active === '1' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $firma->active === '1' ? 'Activă' : 'Inactivă' }}
                        </span>
                    </div>
                    
                    @if($firma->cifra_afaceri > 0)
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Categorie CA</span>
                        <span class="text-sm font-medium text-blue-600">
                            @if($firma->cifra_afaceri < 100000)
                                Micro
                            @elseif($firma->cifra_afaceri < 500000)
                                Mică
                            @elseif($firma->cifra_afaceri < 1000000)
                                Medie
                            @else
                                Mare
                            @endif
                        </span>
                    </div>
                    @endif
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Contact disponibil</span>
                        <span class="text-sm font-medium {{ ($firma->email || $firma->telefon) ? 'text-green-600' : 'text-gray-400' }}">
                            {{ ($firma->email || $firma->telefon) ? 'Da' : 'Nu' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Firme Similare -->
            @if(isset($firme_similare) && $firme_similare->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Firme Similare</h3>
                
                <div class="space-y-3">
                    @foreach($firme_similare as $firma_similara)
                    <div class="border-b border-gray-200 pb-3 last:border-b-0">
                        <a href="{{ route('enterprise.firme.show', $firma_similara->cui) }}" 
                           class="block hover:bg-gray-50 -m-2 p-2 rounded">
                            <div class="font-medium text-sm text-gray-900 hover:text-blue-600">
                                {{ Str::limit($firma_similara->nume, 40) }}
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $firma_similara->judet }}{{ $firma_similara->localitate ? ', ' . $firma_similara->localitate : '' }}
                            </div>
                            @if($firma_similara->cifra_afaceri > 0)
                            <div class="text-xs text-green-600 mt-1">
                                {{ number_format($firma_similara->cifra_afaceri) }} RON
                            </div>
                            @endif
                        </a>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <a href="{{ route('enterprise.firme.index', ['activitate' => $firma->activitate]) }}" 
                       class="text-sm text-blue-600 hover:text-blue-800">
                        Vezi toate firmele din domeniu →
                    </a>
                </div>
            </div>
            @endif

            <!-- Export & Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Acțiuni</h3>
                
                <div class="space-y-3">
                    <button onclick="printFirmaDetails()" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Printează
                    </button>
                    
                    <button onclick="exportFirmaData()" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export CSV
                    </button>
                    
                    @role('admin|superadmin')
                    <button onclick="editFirma()" 
                            class="w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Editează
                    </button>
                    @endrole
                </div>
            </div>

            <!-- Notificări și Observații -->
            @if($firma->obs)
            <div class="bg-yellow-50 rounded-lg border border-yellow-200 p-6">
                <h3 class="text-lg font-semibold text-yellow-800 mb-2">Observații</h3>
                <p class="text-sm text-yellow-700">{{ $firma->obs }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Edit Firma (Admin only) -->
@role('admin|superadmin')
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex justify-center items-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-screen overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Editează Firma</h3>
            </div>
            <form id="editForm">
                <input type="hidden" name="firma_id" value="{{ $firma->firma_id }}">
                
                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nume Firmă</label>
                            <input type="text" name="nume" value="{{ $firma->nume }}" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">CUI</label>
                            <input type="text" name="cui" value="{{ $firma->cui }}" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Județ</label>
                            <input type="text" name="judet" value="{{ $firma->judet }}" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Localitate</label>
                            <input type="text" name="localitate" value="{{ $firma->localitate }}" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ $firma->email }}" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
                            <input type="text" name="telefon" value="{{ $firma->telefon }}" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cifra Afaceri</label>
                            <input type="number" name="cifra_afaceri" value="{{ $firma->cifra_afaceri }}" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="active" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="1" {{ $firma->active === '1' ? 'selected' : '' }}>Activă</option>
                                <option value="0" {{ $firma->active === '0' ? 'selected' : '' }}>Inactivă</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Adresă</label>
                        <textarea name="adresa" rows="2" 
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ $firma->adresa }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Activitate</label>
                        <textarea name="activitate" rows="2" 
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ $firma->activitate }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Observații</label>
                        <textarea name="obs" rows="3" 
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ $firma->obs }}</textarea>
                    </div>
                </div>
                
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button type="button" onclick="hideEditModal()" 
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                        Anulează
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 rounded-lg">
                        Salvează Modificările
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endrole

<script>
// Print functionality
function printFirmaDetails() {
    window.print();
}

// Export functionality
function exportFirmaData() {
    const firmaData = {
        nume: '{{ $firma->nume }}',
        cui: '{{ $firma->cui }}',
        judet: '{{ $firma->judet }}',
        localitate: '{{ $firma->localitate }}',
        adresa: '{{ $firma->adresa }}',
        telefon: '{{ $firma->telefon }}',
        email: '{{ $firma->email }}',
        cifra_afaceri: '{{ $firma->cifra_afaceri }}',
        activitate: '{{ $firma->activitate }}',
        status: '{{ $firma->active === "1" ? "Activă" : "Inactivă" }}'
    };
    
    // Convert to CSV
    const csvContent = Object.entries(firmaData)
        .map(([key, value]) => `"${key}","${value || ''}"`)
        .join('\n');
    
    const header = '"Camp","Valoare"\n';
    const csv = header + csvContent;
    
    // Download
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `firma_${firmaData.cui}_${new Date().toISOString().split('T')[0]}.csv`;
    link.click();
}

@role('admin|superadmin')
// Edit functionality
function editFirma() {
    document.getElementById('editModal').classList.remove('hidden');
}

function hideEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// Edit form submission
document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    formData.append('_method', 'PATCH');
    
    fetch(`{{ route('enterprise.admin.batchUpdate') }}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Firma a fost actualizată cu succes!');
            window.location.reload();
        } else {
            alert('Eroare: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('A apărut o eroare în timpul actualizării.');
    });
    
    hideEditModal();
});
@endrole

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    @role('admin|superadmin')
    const editModal = document.getElementById('editModal');
    if (e.target === editModal) {
        hideEditModal();
    }
    @endrole
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        @role('admin|superadmin')
        hideEditModal();
        @endrole
    }
    
    // Ctrl+P for print
    if (e.ctrlKey && e.key === 'p') {
        e.preventDefault();
        printFirmaDetails();
    }
    
    // Ctrl+E for export
    if (e.ctrlKey && e.key === 'e') {
        e.preventDefault();
        exportFirmaData();
    }
});

// Print styles
const printStyles = `
    @media print {
        .no-print { display: none !important; }
        .print-break { page-break-after: always; }
        body { font-size: 12pt; }
        .container { max-width: none; margin: 0; padding: 0; }
    }
`;

const style = document.createElement('style');
style.textContent = printStyles;
document.head.appendChild(style);
</script>
@endsection