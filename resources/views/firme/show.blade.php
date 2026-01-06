@extends('layouts.app')

@section('title', 'Detalii Firmă - ' . $firma->nume)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1>
                        <i class="fas fa-building"></i> {{ $firma->nume }}
                        @if($firma->isActive())
                            <span class="badge badge-success ml-2">Activ</span>
                        @else
                            <span class="badge badge-danger ml-2">Inactiv</span>
                        @endif
                    </h1>
                    <p class="text-muted mb-0">
                        CUI: <strong>{{ $firma->formatted_cui }}</strong> | 
                        {{ $firma->localitate }}, {{ $firma->judet }}
                    </p>
                </div>
                <div>
                    <a href="{{ route('firme.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Înapoi la listă
                    </a>
                    @if($firma->email)
                        <a href="mailto:{{ $firma->email }}" class="btn btn-success">
                            <i class="fas fa-envelope"></i> Trimite Email
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informații generale -->
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informații Generale</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nume complet:</strong></td>
                                    <td>{{ $firma->nume }}</td>
                                </tr>
                                <tr>
                                    <td><strong>CUI:</strong></td>
                                    <td>
                                        <span class="badge badge-primary">{{ $firma->cui }}</span>
                                        <small class="text-muted">({{ $firma->formatted_cui }})</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Număr înregistrare:</strong></td>
                                    <td>{{ $firma->numar }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Județ:</strong></td>
                                    <td>{{ $firma->judet }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Localitate:</strong></td>
                                    <td>{{ $firma->localitate }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Adresă:</strong></td>
                                    <td>{{ $firma->adresa }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Cifra de afaceri:</strong></td>
                                    <td>
                                        @if($firma->cifra_afaceri > 0)
                                            <span class="text-success font-weight-bold">
                                                {{ number_format($firma->cifra_afaceri) }} RON
                                            </span>
                                        @else
                                            <span class="text-muted">Nu este disponibilă</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Website:</strong></td>
                                    <td>
                                        @if($firma->web)
                                            <a href="{{ $firma->web }}" target="_blank" class="text-primary">
                                                <i class="fas fa-external-link-alt"></i> {{ $firma->web }}
                                            </a>
                                        @else
                                            <span class="text-muted">Nu este disponibil</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($firma->isActive())
                                            <span class="badge badge-success">Activ</span>
                                        @else
                                            <span class="badge badge-danger">Inactiv</span>
                                        @endif
                                        @if($firma->stare)
                                            <small class="text-muted ml-2">({{ $firma->stare }})</small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Creat la:</strong></td>
                                    <td>{{ $firma->created_at ? $firma->created_at->format('d.m.Y H:i') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Actualizat la:</strong></td>
                                    <td>{{ $firma->updated_at ? $firma->updated_at->format('d.m.Y H:i') : 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($firma->activitate)
                        <div class="mt-3">
                            <h6><i class="fas fa-briefcase"></i> Domeniul de activitate:</h6>
                            <p class="alert alert-light">{{ $firma->activitate }}</p>
                        </div>
                    @endif

                    @if($firma->obs)
                        <div class="mt-3">
                            <h6><i class="fas fa-sticky-note"></i> Observații:</h6>
                            <p class="alert alert-info">{{ $firma->obs }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Date financiare -->
            @if($dateFinanciare->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-line"></i> Istoricul Financiar</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>An</th>
                                        <th>Cifra de Afaceri</th>
                                        <th>Profit Net</th>
                                        <th>Datorii</th>
                                        <th>Nr. Angajați</th>
                                        <th>Marja Profit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dateFinanciare as $year)
                                        <tr>
                                            <td><strong>{{ $year->an }}</strong></td>
                                            <td class="text-success">
                                                {{ number_format($year->cifra_af) }} RON
                                            </td>
                                            <td class="{{ $year->profit_net >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ number_format($year->profit_net, 2) }} RON
                                            </td>
                                            <td class="text-warning">
                                                {{ number_format($year->datorie) }} RON
                                            </td>
                                            <td>{{ $year->nr_angajati }}</td>
                                            <td>
                                                <span class="badge {{ $year->profit_margin >= 0 ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $year->profit_margin }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($evolutie && count($evolutie) > 1)
                            <div class="mt-4">
                                <h6>Evoluția Cifrei de Afaceri:</h6>
                                <canvas id="evolutionChart" width="100%" height="50"></canvas>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Firme similare -->
            @if($firmeSimilare->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-search"></i> Firme Similare (același domeniu)</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Nume</th>
                                        <th>Județ</th>
                                        <th>Localitate</th>
                                        <th>CUI</th>
                                        <th>Cifra de Afaceri</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($firmeSimilare as $similara)
                                        <tr>
                                            <td>{{ Str::limit($similara->nume, 30) }}</td>
                                            <td>{{ $similara->judet }}</td>
                                            <td>{{ $similara->localitate }}</td>
                                            <td>{{ $similara->cui }}</td>
                                            <td class="text-success">
                                                {{ $similara->cifra_afaceri > 0 ? number_format($similara->cifra_afaceri) . ' RON' : '-' }}
                                            </td>
                                            <td>
                                                <a href="{{ route('firme.show', $similara->cui) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar cu date de contact -->
        <div class="col-xl-4">
            <!-- Date de contact -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-address-book"></i> Date de Contact</h5>
                </div>
                <div class="card-body">
                    @if($firma->nume_contact)
                        <div class="mb-3">
                            <h6><i class="fas fa-user"></i> Persoana de contact:</h6>
                            <p class="mb-1"><strong>{{ $firma->nume_contact }}</strong></p>
                        </div>
                    @endif

                    @if($firma->telefon)
                        <div class="mb-3">
                            <h6><i class="fas fa-phone"></i> Telefon:</h6>
                            <p class="mb-1">
                                <a href="tel:{{ $firma->telefon }}" class="text-success">
                                    {{ $firma->telefon }}
                                </a>
                            </p>
                        </div>
                    @endif

                    @if($firma->mobil)
                        <div class="mb-3">
                            <h6><i class="fas fa-mobile-alt"></i> Mobil:</h6>
                            <p class="mb-1">
                                <a href="tel:{{ $firma->mobil }}" class="text-success">
                                    {{ $firma->mobil }}
                                </a>
                                @if($firma->retea_contact)
                                    <br><small class="text-muted">Rețea: {{ $firma->retea_contact }}</small>
                                @endif
                            </p>
                        </div>
                    @endif

                    @if($firma->mobil2)
                        <div class="mb-3">
                            <h6><i class="fas fa-mobile-alt"></i> Mobil 2:</h6>
                            <p class="mb-1">
                                <a href="tel:{{ $firma->mobil2 }}" class="text-success">
                                    {{ $firma->mobil2 }}
                                </a>
                            </p>
                        </div>
                    @endif

                    @if($firma->email)
                        <div class="mb-3">
                            <h6><i class="fas fa-envelope"></i> Email:</h6>
                            <p class="mb-1">
                                <a href="mailto:{{ $firma->email }}" class="text-primary">
                                    {{ $firma->email }}
                                </a>
                            </p>
                        </div>
                    @endif

                    <!-- Acțiuni rapide -->
                    <div class="mt-4">
                        <h6>Acțiuni rapide:</h6>
                        <div class="btn-group-vertical w-100">
                            @if($firma->email)
                                <a href="mailto:{{ $firma->email }}" class="btn btn-outline-primary mb-2">
                                    <i class="fas fa-envelope"></i> Trimite Email
                                </a>
                            @endif
                            @if($firma->telefon)
                                <a href="tel:{{ $firma->telefon }}" class="btn btn-outline-success mb-2">
                                    <i class="fas fa-phone"></i> Sună
                                </a>
                            @endif
                            <button class="btn btn-outline-info mb-2" onclick="copyToClipboard('{{ $firma->nume }} - CUI: {{ $firma->cui }}')">
                                <i class="fas fa-copy"></i> Copiază info firmă
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informații SIM/Mobile -->
            @if($firma->nume_mobil || $firma->nr_simuri)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-sim-card"></i> Informații Mobile</h5>
                    </div>
                    <div class="card-body">
                        @if($firma->nume_mobil)
                            <p><strong>Nume mobil:</strong> {{ $firma->nume_mobil }}</p>
                        @endif
                        @if($firma->nr_simuri)
                            <p><strong>Nr. SIM-uri:</strong> {{ $firma->nr_simuri }}</p>
                        @endif
                        @if($firma->factura)
                            <p><strong>Factură:</strong> {{ number_format($firma->factura, 2) }} RON</p>
                        @endif
                        @if($firma->data_final && $firma->data_final != '0000-00-00')
                            <p><strong>Data finală:</strong> {{ \Carbon\Carbon::parse($firma->data_final)->format('d.m.Y') }}</p>
                        @endif

                        @if($firma->nume_mobil2)
                            <hr>
                            <h6>Mobil 2:</h6>
                            <p><strong>Nume:</strong> {{ $firma->nume_mobil2 }}</p>
                            @if($firma->nr_simuri2)
                                <p><strong>Nr. SIM-uri:</strong> {{ $firma->nr_simuri2 }}</p>
                            @endif
                            @if($firma->factura2)
                                <p><strong>Factură:</strong> {{ number_format($firma->factura2, 2) }} RON</p>
                            @endif
                        @endif
                    </div>
                </div>
            @endif

            <!-- Acțiuni administrative -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-cog"></i> Acțiuni</h5>
                </div>
                <div class="card-body">
                    <div class="btn-group-vertical w-100">
                        <a href="{{ route('firme.index', ['nume' => $firma->nume]) }}" 
                           class="btn btn-outline-secondary mb-2">
                            <i class="fas fa-search"></i> Caută firme similare
                        </a>
                        <a href="{{ route('firme.index', ['judet' => $firma->judet]) }}" 
                           class="btn btn-outline-info mb-2">
                            <i class="fas fa-map-marker-alt"></i> Toate firmele din {{ $firma->judet }}
                        </a>
                        <button class="btn btn-outline-warning" onclick="printPage()">
                            <i class="fas fa-print"></i> Printează detalii
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Graficul de evoluție financiară
@if($evolutie && count($evolutie) > 1)
const ctx = document.getElementById('evolutionChart').getContext('2d');
const evolutionData = @json($evolutie);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: evolutionData.map(item => item.an),
        datasets: [{
            label: 'Cifra de Afaceri (RON)',
            data: evolutionData.map(item => item.cifra_afaceri),
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            tension: 0.1,
            fill: true
        }, {
            label: 'Profit Net (RON)',
            data: evolutionData.map(item => item.profit_net),
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.1,
            fill: false
        }]
    },
    options: {
        responsive: true,
        interaction: {
            intersect: false,
        },
        plugins: {
            legend: {
                position: 'bottom',
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString() + ' RON';
                    }
                }
            }
        }
    }
});
@endif

// Funcții helper
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Feedback vizual
        const btn = event.target.closest('button');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copiat!';
        btn.classList.add('btn-success');
        
        setTimeout(function() {
            btn.innerHTML = originalHtml;
            btn.classList.remove('btn-success');
        }, 2000);
    });
}

function printPage() {
    window.print();
}

// Tooltip pentru toate elementele cu title
$('[title]').tooltip();
</script>

<style>
@media print {
    .btn, .card-header, nav, .sidebar {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .container-fluid {
        padding: 0 !important;
    }
}
</style>
@endsection