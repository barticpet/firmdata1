@extends('layouts.app')

@section('title', 'Dashboard Firme')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1><i class="fas fa-chart-bar"></i> Dashboard Firme</h1>
                <div>
                    <a href="{{ route('firme.index') }}" class="btn btn-primary">
                        <i class="fas fa-list"></i> Lista Firmelor
                    </a>
                    <a href="{{ route('firme.export') }}" class="btn btn-success">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistici Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-75 small">Total Firme</div>
                            <div class="text-lg font-weight-bold">{{ number_format($statistici['total_firme'] ?? 0) }}</div>
                        </div>
                        <i class="fas fa-building fa-2x text-white-50"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('firme.index') }}">Vezi toate firmele</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-75 small">Firme Active</div>
                            <div class="text-lg font-weight-bold">{{ number_format($statistici['firme_active'] ?? 0) }}</div>
                        </div>
                        <i class="fas fa-check-circle fa-2x text-white-50"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('firme.index', ['active' => 1]) }}">Vezi firmele active</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-75 small">Județe</div>
                            <div class="text-lg font-weight-bold">{{ $statistici['judete_total'] ?? 0 }}</div>
                        </div>
                        <i class="fas fa-map-marker-alt fa-2x text-white-50"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="small text-white">Acoperire națională</span>
                    <div class="small text-white"><i class="fas fa-info-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-75 small">CA Totală</div>
                            <div class="text-lg font-weight-bold">{{ number_format(($statistici['cifra_afaceri_totala'] ?? 0) / 1000000, 1) }}M</div>
                        </div>
                        <i class="fas fa-euro-sign fa-2x text-white-50"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="small text-white">RON (milioane)</span>
                    <div class="small text-white"><i class="fas fa-chart-line"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Top Firme -->
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-trophy"></i> Top 10 Firme (Cifra de Afaceri)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nume</th>
                                    <th>Județ</th>
                                    <th>Cifra Afaceri</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topFirme as $index => $firma)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <a href="{{ route('firme.show', $firma->cui) }}" class="text-decoration-none">
                                                {{ Str::limit($firma->nume, 30) }}
                                            </a>
                                        </td>
                                        <td><span class="badge badge-secondary">{{ $firma->judet }}</span></td>
                                        <td class="font-weight-bold text-success">
                                            {{ number_format($firma->cifra_afaceri / 1000000, 2) }}M RON
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Nu există date disponibile</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Județe -->
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-map"></i> Top 10 Județe (Numărul de Firme)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Județ</th>
                                    <th>Număr Firme</th>
                                    <th>Procent</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topJudete as $index => $judet)
                                    @php
                                        $procent = ($statistici['total_firme'] > 0) ? 
                                            round(($judet->total / $statistici['total_firme']) * 100, 1) : 0;
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <a href="{{ route('firme.index', ['judet' => $judet->judet]) }}" 
                                               class="text-decoration-none">
                                                <strong>{{ $judet->judet }}</strong>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-primary">{{ number_format($judet->total) }}</span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" role="progressbar" 
                                                     style="width: {{ $procent }}%" 
                                                     aria-valuenow="{{ $procent }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    {{ $procent }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Nu există date disponibile</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafice și analize suplimentare -->
    <div class="row">
        <!-- Graficul cu distribuția pe județe -->
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-pie"></i> Distribuția Firmelor pe Județe
                </div>
                <div class="card-body">
                    <canvas id="judetChart" width="100%" height="40"></canvas>
                </div>
            </div>
        </div>

        <!-- Statistici rapide -->
        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-info-circle"></i> Statistici Rapide
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6>Contactabilitate:</h6>
                        <div class="progress mb-2">
                            @php
                                $procentEmail = ($statistici['total_firme'] > 0) ? 
                                    round(($statistici['firme_cu_email'] / $statistici['total_firme']) * 100, 1) : 0;
                            @endphp
                            <div class="progress-bar bg-success" style="width: {{ $procentEmail }}%">
                                {{ $procentEmail }}%
                            </div>
                        </div>
                        <small class="text-muted">
                            {{ number_format($statistici['firme_cu_email'] ?? 0) }} firme cu email
                        </small>
                    </div>

                    <div class="mb-3">
                        <div class="progress mb-2">
                            @php
                                $procentTelefon = ($statistici['total_firme'] > 0) ? 
                                    round(($statistici['firme_cu_telefon'] / $statistici['total_firme']) * 100, 1) : 0;
                            @endphp
                            <div class="progress-bar bg-info" style="width: {{ $procentTelefon }}%">
                                {{ $procentTelefon }}%
                            </div>
                        </div>
                        <small class="text-muted">
                            {{ number_format($statistici['firme_cu_telefon'] ?? 0) }} firme cu telefon
                        </small>
                    </div>

                    <hr>

                    <div class="mb-2">
                        <strong>Status Firme:</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-success">Active:</span>
                        <span class="font-weight-bold">{{ number_format($statistici['firme_active'] ?? 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-danger">Inactive:</span>
                        <span class="font-weight-bold">{{ number_format($statistici['firme_inactive'] ?? 0) }}</span>
                    </div>
                </div>
            </div>

            <!-- Test conexiune -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-plug"></i> Status Conexiune
                </div>
                <div class="card-body text-center">
                    <button id="testConnection" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-check-circle"></i> Testează Conexiunea
                    </button>
                    <div id="connectionStatus" class="mt-2"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    // Test conexiune
    $('#testConnection').click(function() {
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Testez...');
        
        $.get('/api/firme/test')
            .done(function(response) {
                const status = $('#connectionStatus');
                if (response.status === 'success') {
                    status.html('<div class="alert alert-success alert-sm">' + response.message + '</div>');
                } else {
                    status.html('<div class="alert alert-danger alert-sm">' + response.message + '</div>');
                }
            })
            .fail(function() {
                $('#connectionStatus').html('<div class="alert alert-danger alert-sm">Eroare la testarea conexiunii</div>');
            })
            .always(function() {
                btn.prop('disabled', false).html('<i class="fas fa-check-circle"></i> Testează Conexiunea');
            });
    });

    // Graficul cu județe
    const ctx = document.getElementById('judetChart').getContext('2d');
    const topJudeteData = @json($topJudete->take(10));
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: topJudeteData.map(item => item.judet),
            datasets: [{
                data: topJudeteData.map(item => item.total),
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
                    '#9966FF', '#FF9F40', '#FF6384', '#36A2EB', 
                    '#FFCE56', '#4BC0C0'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return context.label + ': ' + context.parsed.toLocaleString() + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Auto-refresh statistici la fiecare 5 minute
    setInterval(function() {
        location.reload();
    }, 300000); // 5 minute
});
</script>
@endsection