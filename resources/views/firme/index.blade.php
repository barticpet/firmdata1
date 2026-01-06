@extends('layouts.app')

@section('title', 'Lista Firmelor')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1><i class="fas fa-building"></i> Lista Firmelor</h1>
                <div>
                    <a href="{{ route('firme.dashboard') }}" class="btn btn-info">
                        <i class="fas fa-chart-bar"></i> Dashboard
                    </a>
                    <a href="{{ route('firme.export', request()->query()) }}" class="btn btn-success">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtre și căutare -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter"></i> Filtre și Căutare</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('firme.index') }}" id="filterForm">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="nume">Nume Firmă:</label>
                            <input type="text" id="nume" name="nume" class="form-control" 
                                   value="{{ $filters['nume'] ?? '' }}" 
                                   placeholder="Caută după nume...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="cui">CUI:</label>
                            <input type="text" id="cui" name="cui" class="form-control" 
                                   value="{{ $filters['cui'] ?? '' }}" 
                                   placeholder="CUI...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="judet">Județ:</label>
                            <select id="judet" name="judet" class="form-control">
                                <option value="">Toate județele</option>
                                @foreach($topJudete as $judet)
                                    <option value="{{ $judet->judet }}" 
                                            {{ ($filters['judet'] ?? '') == $judet->judet ? 'selected' : '' }}>
                                        {{ $judet->judet }} ({{ $judet->total }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="localitate">Localitate:</label>
                            <input type="text" id="localitate" name="localitate" class="form-control" 
                                   value="{{ $filters['localitate'] ?? '' }}" 
                                   placeholder="Localitate...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="active">Status:</label>
                            <select id="active" name="active" class="form-control">
                                <option value="">Toate</option>
                                <option value="1" {{ ($filters['active'] ?? '') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ ($filters['active'] ?? '') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sortare -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="sort_by">Sortează după:</label>
                            <select id="sort_by" name="sort_by" class="form-control">
                                <option value="nume" {{ ($filters['sort_by'] ?? 'nume') == 'nume' ? 'selected' : '' }}>Nume</option>
                                <option value="cifra_afaceri" {{ ($filters['sort_by'] ?? '') == 'cifra_afaceri' ? 'selected' : '' }}>Cifra de afaceri</option>
                                <option value="cui" {{ ($filters['sort_by'] ?? '') == 'cui' ? 'selected' : '' }}>CUI</option>
                                <option value="updated_at" {{ ($filters['sort_by'] ?? '') == 'updated_at' ? 'selected' : '' }}>Data actualizare</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="sort_direction">Direcție:</label>
                            <select id="sort_direction" name="sort_direction" class="form-control">
                                <option value="asc" {{ ($filters['sort_direction'] ?? 'asc') == 'asc' ? 'selected' : '' }}>Crescător</option>
                                <option value="desc" {{ ($filters['sort_direction'] ?? '') == 'desc' ? 'selected' : '' }}>Descrescător</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div class="btn-group d-block">
                                <a href="{{ route('firme.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Reset Filtre
                                </a>
                                <button type="button" id="quickStats" class="btn btn-outline-info">
                                    <i class="fas fa-chart-pie"></i> Statistici Rapide
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistici rapide (afișate la cerere) -->
    <div id="quickStatsCard" class="card mb-4" style="display: none;">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-2">
                    <h4 class="text-primary">{{ number_format($statistici['total_firme']) }}</h4>
                    <small>Total firme</small>
                </div>
                <div class="col-md-2">
                    <h4 class="text-success">{{ number_format($statistici['firme_active']) }}</h4>
                    <small>Active</small>
                </div>
                <div class="col-md-2">
                    <h4 class="text-info">{{ $statistici['judete_total'] }}</h4>
                    <small>Județe</small>
                </div>
                <div class="col-md-3">
                    <h4 class="text-warning">{{ number_format(($statistici['cifra_afaceri_totala'] ?? 0) / 1000000, 1) }}M</h4>
                    <small>CA totală (RON)</small>
                </div>
                <div class="col-md-3">
                    <h4 class="text-secondary">{{ number_format($statistici['firme_cu_email']) }}</h4>
                    <small>Cu date de contact</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Rezultate -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                Rezultate 
                @if($firme->total() > 0)
                    ({{ number_format($firme->total()) }} {{ $firme->total() == 1 ? 'firmă găsită' : 'firme găsite' }})
                @endif
            </h5>
            <div>
                <select id="perPage" class="form-control form-control-sm d-inline-block w-auto">
                    <option value="25" {{ request('per_page', 25) == 25 ? 'selected' : '' }}>25 per pagină</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per pagină</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per pagină</option>
                </select>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nume Firmă</th>
                            <th>CUI</th>
                            <th>Județ</th>
                            <th>Localitate</th>
                            <th>Activitate</th>
                            <th>CA (RON)</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($firme as $firma)
                            <tr>
                                <td>{{ $firma->firma_id }}</td>
                                <td>
                                    <strong>{{ Str::limit($firma->nume, 40) }}</strong>
                                    @if($firma->web)
                                        <br><small>
                                            <a href="{{ $firma->web }}" target="_blank" class="text-info">
                                                <i class="fas fa-globe"></i> Website
                                            </a>
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-secondary">{{ $firma->cui }}</span>
                                </td>
                                <td>{{ $firma->judet }}</td>
                                <td>{{ $firma->localitate }}</td>
                                <td>
                                    <small>{{ Str::limit($firma->activitate, 50) }}</small>
                                </td>
                                <td class="text-right">
                                    @if($firma->cifra_afaceri > 0)
                                        <strong class="text-success">
                                            {{ number_format($firma->cifra_afaceri) }}
                                        </strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($firma->nume_contact)
                                        <small><strong>{{ $firma->nume_contact }}</strong></small><br>
                                    @endif
                                    @if($firma->telefon)
                                        <small><i class="fas fa-phone text-success"></i> {{ $firma->telefon }}</small><br>
                                    @endif
                                    @if($firma->email)
                                        <small><i class="fas fa-envelope text-primary"></i> {{ Str::limit($firma->email, 20) }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($firma->isActive())
                                        <span class="badge badge-success">Activ</span>
                                    @else
                                        <span class="badge badge-danger">Inactiv</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('firme.show', $firma->cui) }}" 
                                           class="btn btn-outline-primary btn-sm" 
                                           title="Vezi detalii">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="btn btn-outline-info btn-sm view-financial" 
                                                data-firma-id="{{ $firma->firma_id }}"
                                                data-firma-nume="{{ $firma->nume }}"
                                                title="Date financiare">
                                            <i class="fas fa-chart-line"></i>
                                        </button>
                                        @if($firma->email)
                                            <a href="mailto:{{ $firma->email }}" 
                                               class="btn btn-outline-success btn-sm" 
                                               title="Trimite email">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    <i class="fas fa-search fa-2x mb-3"></i><br>
                                    Nu au fost găsite firme cu criteriile specificate.<br>
                                    <small>Încearcă să modifici filtrele sau să resetezi căutarea.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($firme->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        {{ $firme->appends(request()->query())->links() }}
                    </div>
                    <div class="text-muted">
                        <small>
                            Afișate {{ $firme->firstItem() ?? 0 }} - {{ $firme->lastItem() ?? 0 }} 
                            din {{ number_format($firme->total()) }} rezultate
                        </small>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal pentru date financiare -->
<div class="modal fade" id="financialModal" tabindex="-1" role="dialog" aria-labelledby="financialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="financialModalLabel">
                    <i class="fas fa-chart-line"></i> Date Financiare - <span id="modalFirmaName"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="financialData">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Se încarcă...</span>
                    </div>
                    <p class="mt-2">Se încarcă datele financiare...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Închide</button>
                <button type="button" class="btn btn-primary" id="exportFinancialData" style="display: none;">
                    <i class="fas fa-download"></i> Export Excel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal pentru căutare avansată -->
<div class="modal fade" id="advancedSearchModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-search-plus"></i> Căutare Avansată
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="advancedSearchForm">
                    <div class="form-group">
                        <label for="search_term">Termen de căutare:</label>
                        <input type="text" id="search_term" class="form-control" placeholder="Introdu termenul...">
                    </div>
                    <div class="form-group">
                        <label for="search_type">Caută în:</label>
                        <select id="search_type" class="form-control">
                            <option value="nume">Numele firmei</option>
                            <option value="cui">CUI</option>
                            <option value="activitate">Activitatea</option>
                            <option value="contact">Persoana de contact</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="min_ca">Cifra de afaceri minimă (RON):</label>
                        <input type="number" id="min_ca" class="form-control" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label for="max_ca">Cifra de afaceri maximă (RON):</label>
                        <input type="number" id="max_ca" class="form-control" placeholder="999999999">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Anulează</button>
                <button type="button" class="btn btn-primary" id="executeAdvancedSearch">
                    <i class="fas fa-search"></i> Caută
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Auto-submit pe schimbarea filtrelor
    $('#judet, #active, #sort_by, #sort_direction').change(function() {
        $('#filterForm').submit();
    });

    // Schimbarea numărului de rezultate per pagină
    $('#perPage').change(function() {
        const url = new URL(window.location);
        url.searchParams.set('per_page', $(this).val());
        url.searchParams.delete('page'); // Reset la prima pagină
        window.location.href = url.toString();
    });

    // Toggle statistici rapide
    $('#quickStats').click(function() {
        $('#quickStatsCard').slideToggle();
        const icon = $(this).find('i');
        if (icon.hasClass('fa-chart-pie')) {
            icon.removeClass('fa-chart-pie').addClass('fa-eye-slash');
        } else {
            icon.removeClass('fa-eye-slash').addClass('fa-chart-pie');
        }
    });

    // Căutare în timp real pentru nume (cu debounce)
    let searchTimeout;
    $('#nume').on('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = $(this).val();
        searchTimeout = setTimeout(function() {
            if (searchTerm.length >= 3 || searchTerm.length === 0) {
                $('#filterForm').submit();
            }
        }, 500);
    });

    // Vezi date financiare
    $('.view-financial').click(function() {
        const firmaId = $(this).data('firma-id');
        const firmaNume = $(this).data('firma-nume');
        
        $('#modalFirmaName').text(firmaNume);
        $('#financialModal').modal('show');
        $('#exportFinancialData').hide();
        
        // Resetează conținutul modal-ului
        $('#financialData').html(`
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Se încarcă...</span>
                </div>
                <p class="mt-2">Se încarcă datele financiare...</p>
            </div>
        `);

        // Încarcă datele financiare
        $.get(`/api/firme/${firmaId}/financiar`)
            .done(function(response) {
                if (response.success && response.data.length > 0) {
                    let html = `
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead class="thead-light">
                                    <tr>
                                        <th>An</th>
                                        <th>Cifra de Afaceri</th>
                                        <th>Profit Net</th>
                                        <th>Datorii</th>
                                        <th>Angajați</th>
                                        <th>Marja Profit</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    
                    let totalCA = 0;
                    let totalProfit = 0;
                    
                    response.data.forEach(function(year) {
                        const profitMargin = year.cifra_af > 0 ? 
                            ((year.profit_net / year.cifra_af) * 100).toFixed(1) : '0';
                        
                        totalCA += parseInt(year.cifra_af);
                        totalProfit += parseFloat(year.profit_net);
                        
                        html += `
                            <tr>
                                <td><strong>${year.an}</strong></td>
                                <td class="text-success">${parseInt(year.cifra_af).toLocaleString()} RON</td>
                                <td class="${year.profit_net >= 0 ? 'text-success' : 'text-danger'}">
                                    ${parseFloat(year.profit_net).toLocaleString()} RON
                                </td>
                                <td class="text-warning">${parseInt(year.datorie).toLocaleString()} RON</td>
                                <td class="text-center">${year.nr_angajati}</td>
                                <td>
                                    <span class="badge ${profitMargin >= 0 ? 'badge-success' : 'badge-danger'}">
                                        ${profitMargin}%
                                    </span>
                                </td>
                            </tr>
                        `;
                    });
                    
                    // Adaugă total
                    html += `
                            <tr class="table-info font-weight-bold">
                                <td><strong>TOTAL</strong></td>
                                <td class="text-success"><strong>${totalCA.toLocaleString()} RON</strong></td>
                                <td class="${totalProfit >= 0 ? 'text-success' : 'text-danger'}">
                                    <strong>${totalProfit.toLocaleString()} RON</strong>
                                </td>
                                <td colspan="3"></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                    `;
                    
                    // Adaugă și un grafic simplu dacă sunt mai mulți ani
                    if (response.data.length > 1) {
                        html += `
                            <hr>
                            <h6 class="text-center">Evoluția Financiară:</h6>
                            <canvas id="evolutionChart" width="400" height="200"></canvas>
                        `;
                    }
                    
                    $('#financialData').html(html);
                    $('#exportFinancialData').show();
                    
                    // Creează graficul dacă există mai mulți ani
                    if (response.data.length > 1 && typeof Chart !== 'undefined') {
                        const ctx = document.getElementById('evolutionChart');
                        if (ctx) {
                            new Chart(ctx.getContext('2d'), {
                                type: 'line',
                                data: {
                                    labels: response.data.map(item => item.an),
                                    datasets: [{
                                        label: 'Cifra de Afaceri (RON)',
                                        data: response.data.map(item => item.cifra_af),
                                        borderColor: '#007bff',
                                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                                        tension: 0.1,
                                        fill: true
                                    }, {
                                        label: 'Profit Net (RON)',
                                        data: response.data.map(item => item.profit_net),
                                        borderColor: '#28a745',
                                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                                        tension: 0.1,
                                        fill: false
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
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
                                    },
                                    interaction: {
                                        intersect: false,
                                        mode: 'index'
                                    }
                                }
                            });
                        }
                    }
                    
                } else {
                    $('#financialData').html(`
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle fa-2x mb-2"></i><br>
                            <strong>Nu sunt disponibile date financiare</strong><br>
                            <small>Pentru această firmă nu există încă informații financiare în sistem.</small>
                        </div>
                    `);
                }
            })
            .fail(function(xhr) {
                let errorMessage = 'Eroare la încărcarea datelor financiare.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                $('#financialData').html(`
                    <div class="alert alert-danger text-center">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                        <strong>Eroare</strong><br>
                        <small>${errorMessage}</small>
                    </div>
                `);
            });
    });

    // Shortcut-uri cu tastatura
    $(document).keydown(function(e) {
        // Ctrl+F pentru focus pe căutare
        if (e.ctrlKey && e.keyCode === 70) {
            e.preventDefault();
            $('#nume').focus().select();
        }
        
        // Escape pentru reset filtre
        if (e.keyCode === 27) {
            if ($('.modal.show').length === 0) {
                window.location.href = '{{ route("firme.index") }}';
            }
        }
        
        // Ctrl+Shift+S pentru căutare avansată
        if (e.ctrlKey && e.shiftKey && e.keyCode === 83) {
            e.preventDefault();
            $('#advancedSearchModal').modal('show');
        }
    });

    // Tooltip pentru butoane
    $('[title]').tooltip();

    // Highlight pentru search terms
    const searchTerm = '{{ $filters["nume"] ?? "" }}';
    if (searchTerm.length > 0) {
        $('tbody td').each(function() {
            const text = $(this).text();
            if (text.toLowerCase().includes(searchTerm.toLowerCase())) {
                const regex = new RegExp(`(${searchTerm.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
                const highlightedText = text.replace(regex, '<mark>$1</mark>');
                $(this).html(highlightedText);
            }
        });
    }

    // Export CSV cu filtrele curente
    $('#exportCurrent').click(function() {
        const currentUrl = new URL(window.location);
        currentUrl.pathname = '{{ route("firme.export") }}';
        window.open(currentUrl.toString(), '_blank');
    });

    // Loading state pentru form submit
    $('#filterForm').submit(function() {
        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        
        // Re-enable după 3 secunde în caz că nu se reîncarcă pagina
        setTimeout(function() {
            submitBtn.prop('disabled', false).html('<i class="fas fa-search"></i>');
        }, 3000);
    });

    // Afișează numărul de rezultate în timp real (opțional)
    let resultCountTimeout;
    $('#nume, #cui, #localitate').on('input', function() {
        clearTimeout(resultCountTimeout);
        resultCountTimeout = setTimeout(function() {
            // Aici poți adăuga o cerere AJAX pentru a afișa numărul de rezultate
            // fără a reîncărca pagina
        }, 1000);
    });

    // Actualizare automată (opțional, pentru dashboards live)
    if (window.location.search.includes('auto_refresh=1')) {
        setInterval(function() {
            location.reload();
        }, 30000); // 30 secunde
    }

    // Persistă filtrele în localStorage pentru o experiență mai bună
    function saveFilters() {
        const filters = {
            nume: $('#nume').val(),
            cui: $('#cui').val(),
            judet: $('#judet').val(),
            localitate: $('#localitate').val(),
            active: $('#active').val(),
            sort_by: $('#sort_by').val(),
            sort_direction: $('#sort_direction').val()
        };
        localStorage.setItem('firme_filters', JSON.stringify(filters));
    }

    // Salvează filtrele la schimbare
    $('#filterForm input, #filterForm select').change(saveFilters);
});

// Funcții globale
window.refreshResults = function() {
    location.reload();
};

window.clearAllFilters = function() {
    localStorage.removeItem('firme_filters');
    window.location.href = '{{ route("firme.index") }}';
};

window.exportCurrentResults = function() {
    const currentUrl = new URL(window.location);
    currentUrl.pathname = '{{ route("firme.export") }}';
    window.open(currentUrl.toString(), '_blank');
};

// Detectare scroll pentru notificări (opțional)
let isAtBottom = false;
$(window).scroll(function() {
    const scrollPosition = $(window).scrollTop() + $(window).height();
    const documentHeight = $(document).height();
    
    if (scrollPosition >= documentHeight - 50) {
        if (!isAtBottom && $('.pagination').length > 0) {
            isAtBottom = true;
            // Poți adăuga o notificare subtilă pentru paginare
            showPaginationHint();
        }
    } else {
        isAtBottom = false;
    }
});

function showPaginationHint() {
    if ($('.pagination-hint').length === 0) {
        const hint = $(`
            <div class="pagination-hint alert alert-info alert-dismissible fade show position-fixed" 
                 style="bottom: 20px; right: 20px; z-index: 1050; max-width: 300px;">
                <small>
                    <i class="fas fa-info-circle"></i> 
                    Folosește paginarea de mai jos pentru a vedea mai multe rezultate.
                </small>
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `);
        $('body').append(hint);
        
        // Auto-remove după 5 secunde
        setTimeout(function() {
            hint.fadeOut();
        }, 5000);
    }
}

// Export date financiare
$('#exportFinancialData').click(function() {
    const firmaId = $('.view-financial.active').data('firma-id') || 
                   $('#financialModal').data('current-firma-id');
    
    if (firmaId) {
        window.open(`/api/firme/${firmaId}/financiar?format=excel`, '_blank');
    }
});

// Căutare avansată
$('#executeAdvancedSearch').click(function() {
    const term = $('#search_term').val();
    const type = $('#search_type').val();
    const minCA = $('#min_ca').val();
    const maxCA = $('#max_ca').val();
    
    if (!term) {
        alert('Te rog introdu un termen de căutare.');
        return;
    }
    
    // Construiește URL-ul cu parametrii de căutare
    const searchParams = new URLSearchParams();
    searchParams.set(type, term);
    
    if (minCA) searchParams.set('min_cifra_afaceri', minCA);
    if (maxCA) searchParams.set('max_cifra_afaceri', maxCA);
    
    window.location.href = '{{ route("firme.index") }}?' + searchParams.toString();
});

// Resetează form-ul de căutare avansată când se deschide modal-ul
$('#advancedSearchModal').on('show.bs.modal', function() {
    $('#advancedSearchForm')[0].reset();
    $('#search_term').focus();
});
</script>

<!-- Chart.js pentru graficele din modal -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- CSS suplimentar pentru styling îmbunătățit -->
<style>
/* Îmbunătățiri pentru tabel */
.table th {
    border-top: none;
    font-weight: 600;
    background-color: #f8f9fa;
    position: sticky;
    top: 0;
    z-index: 10;
}

.table td {
    vertical-align: middle;
    border-top: 1px solid #dee2e6;
}

.table tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

/* Badge styling */
.badge {
    font-size: 0.75em;
    font-weight: 500;
}

.badge-secondary {
    background-color: #6c757d;
}

/* Button group improvements */
.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    line-height: 1.5;
}

/* Form controls */
.form-control-sm {
    height: calc(1.5em + 0.5rem + 2px);
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    line-height: 1.5;
}

/* Card improvements */
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header {
    background-color: rgba(0, 0, 0, 0.03);
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header h5 {
    margin-bottom: 0;
    font-weight: 600;
}

/* Highlight search terms */
mark {
    background-color: #fff3cd;
    padding: 0.1em 0.2em;
    border-radius: 0.2em;
    font-weight: 500;
}

/* Loading states */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

.spinner-border-sm {
    width: 1rem;
    height: 1rem;
}

/* Modal improvements */
.modal-lg {
    max-width: 900px;
}

.modal-body {
    max-height: 70vh;
    overflow-y: auto;
}

/* Pagination styling */
.pagination {
    margin-bottom: 0;
}

.pagination .page-link {
    border-radius: 0.375rem;
    margin: 0 0.125rem;
    border: 1px solid #dee2e6;
}

.pagination .page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .container-fluid {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-group .btn {
        padding: 0.375rem 0.5rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn-group {
        width: 100%;
    }
    
    .btn-group .btn {
        flex: 1;
    }
}

@media (max-width: 576px) {
    .table thead {
        display: none;
    }
    
    .table tr {
        display: block;
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 5px;
    }
    
    .table td {
        display: block;
        text-align: right;
        border: none;
        padding: 5px 0;
    }
    
    .table td:before {
        content: attr(data-label) ": ";
        float: left;
        font-weight: bold;
    }
}

/* Status indicators */
.text-success {
    color: #28a745 !important;
}

.text-danger {
    color: #dc3545 !important;
}

.text-warning {
    color: #ffc107 !important;
}

.text-info {
    color: #17a2b8 !important;
}

/* Animation pentru loading */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.fade-in {
    animation: fadeIn 0.3s ease-in;
}

/* Tooltip customization */
.tooltip {
    font-size: 0.875rem;
}

/* Quick stats card */
#quickStatsCard {
    border-left: 4px solid #007bff;
}

#quickStatsCard .col-md-2, 
#quickStatsCard .col-md-3 {
    border-right: 1px solid #dee2e6;
}

#quickStatsCard .col-md-2:last-child,
#quickStatsCard .col-md-3:last-child {
    border-right: none;
}

/* Filter form enhancements */
.form-group label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 0.25rem;
}

.form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Button hover effects */
.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.btn:active {
    transform: translateY(0);
}

/* Print styles */
@media print {
    .btn, .modal, .card-header, .pagination, nav {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .table {
        font-size: 12px;
    }
    
    .container-fluid {
        padding: 0 !important;
    }
}

/* Accessibility improvements */
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

/* Focus indicators */
.btn:focus,
.form-control:focus,
.form-select:focus {
    outline: 2px solid #007bff;
    outline-offset: 2px;
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .table {
        border: 2px solid;
    }
    
    .btn {
        border: 2px solid;
    }
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
    .btn:hover {
        transform: none;
    }
    
    .fade-in {
        animation: none;
    }
}
</style>
@endsection