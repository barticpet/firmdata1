@extends('layouts.app')

@section('title', 'Detalii Utilizator')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Detalii Utilizator</h1>
                    <p class="mt-2 text-sm text-gray-600">Informații complete despre {{ $user->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('superadmin.users.edit', $user) }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Editează
                    </a>
                    <a href="{{ route('superadmin.users.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Înapoi la listă
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- User Profile Card -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Profil Utilizator</h3>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center space-x-6">
                            <div class="flex-shrink-0">
                                <div class="h-20 w-20 rounded-full bg-gray-300 flex items-center justify-center">
                                    <span class="text-2xl font-medium text-gray-700">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h4>
                                <p class="text-gray-600">{{ $user->email }}</p>
                                <div class="flex items-center space-x-4 mt-3">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border {{ $user->role_badge_color }}">
                                        {{ $user->role_display }}
                                    </span>
                                    <span class="inline-flex items-center text-sm {{ $user->status_color }}">
                                        <svg class="w-2 h-2 mr-1.5" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        {{ $user->status_text }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Informații Cont</h3>
                    </div>
                    <div class="p-6">
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-6">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">ID Utilizator</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $user->id }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Data Creării</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $user->formatted_created_at }}
                                    <span class="text-gray-500">({{ $user->account_age_days }} zile)</span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email Verificat</dt>
                                <dd class="mt-1 flex items-center">
                                    @if($user->email_verified_at)
                                        <svg class="w-4 h-4 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-green-600">
                                            Da ({{ $user->email_verified_at->format('d.m.Y H:i') }})
                                        </span>
                                    @else
                                        <svg class="w-4 h-4 text-red-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-red-600">Nu</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Ultima Conectare</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $user->last_login_at ? $user->last_login_at->format('d.m.Y H:i') : 'Niciodată' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Subscriptions -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900">Abonamente ({{ $user->subscriptions->count() }})</h3>
                            <button onclick="showSubscriptionModal({{ $user->id }})" 
                                    class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Adaugă abonament
                            </button>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($user->subscriptions->count() > 0)
                        <div class="space-y-4">
                            @foreach($user->subscriptions as $subscription)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <h4 class="text-sm font-medium text-gray-900">
                                                {{ $subscription->plan->name ?? $subscription->type }}
                                            </h4>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                                {{ $subscription->status === 'active' ? 'bg-green-100 text-green-800' : 
                                                   ($subscription->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') }}">
                                                {{ ucfirst($subscription->status) }}
                                            </span>
                                        </div>
                                        <div class="mt-1 flex items-center space-x-4 text-xs text-gray-500">
                                            <span>Început: {{ $subscription->start_date->format('d.m.Y') }}</span>
                                            <span>Sfârșit: {{ $subscription->end_date->format('d.m.Y') }}</span>
                                            @if($subscription->plan)
                                            <span>
                                                Preț: {{ $subscription->plan->getFormattedPriceMonthly() }}/lună
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-sm text-gray-500 space-x-2">
                                        <button onclick="editSubscription({{ $subscription->id }})" 
                                                class="text-blue-600 hover:text-blue-900">
                                            Editează
                                        </button>
                                        @if($subscription->status === 'active')
                                        <button onclick="cancelSubscription({{ $subscription->id }})" 
                                                class="text-red-600 hover:text-red-900">
                                            Anulează
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-6">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Niciun abonament</h3>
                            <p class="mt-1 text-sm text-gray-500">Utilizatorul nu are încă abonamente active.</p>
                            <div class="mt-6">
                                <button onclick="showSubscriptionModal({{ $user->id }})" 
                                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Atașează Abonament
                                </button>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Quick Stats -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Statistici Rapide</h3>
                    </div>
                    <div class="p-6">
                        <dl class="space-y-4">
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Total abonamente</dt>
                                <dd class="text-sm font-semibold text-gray-900">{{ $user->subscriptions->count() }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Abonamente active</dt>
                                <dd class="text-sm font-semibold text-green-600">{{ $user->subscriptions->where('status', 'active')->count() }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Vechime cont</dt>
                                <dd class="text-sm font-semibold text-gray-900">{{ $user->account_age_days }} zile</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Ultima conectare</dt>
                                <dd class="text-sm font-semibold text-gray-900">
                                    @if($user->last_login_at)
                                        {{ $user->last_login_at->diffForHumans() }}
                                    @else
                                        <span class="text-gray-500">Niciodată</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Quick Actions -->
                @if($user->id !== auth()->id())
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Acțiuni Rapide</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            
                            <!-- Toggle Status -->
                            <button onclick="toggleUserStatus({{ $user->id }})" 
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                                </svg>
                                {{ $user->isActive() ? 'Dezactivează Cont' : 'Activează Cont' }}
                            </button>

                            <!-- Change Role -->
                            <div class="w-full">
                                <label for="quick-role-change" class="block text-xs font-medium text-gray-700 mb-1">Schimbă rolul:</label>
                                <select onchange="changeUserRole({{ $user->id }}, this.value)" 
                                        id="quick-role-change"
                                        class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Utilizator</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrator</option>
                                    <option value="superadmin" {{ $user->role === 'superadmin' ? 'selected' : '' }}>Super Administrator</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Danger Zone -->
                @if($user->canBeDeleted())
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-red-50 border-b border-red-200">
                        <h3 class="text-lg font-medium text-red-900">Zona Periculoasă</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <p class="text-sm text-gray-600">
                                Acțiunile de aici sunt permanente și nu pot fi anulate.
                            </p>
                            
                            <button onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')" 
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-red-300 shadow-sm text-sm font-medium rounded-md text-red-700 bg-red-50 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Șterge Utilizator Permanent
                            </button>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

<!-- Modal pentru ștergere -->
<div id="delete-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.882 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-5">Confirmare Ștergere</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500" id="delete-message">
                    Ești sigur că vrei să ștergi acest utilizator? Această acțiune nu poate fi anulată.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button id="confirm-delete" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                    Șterge
                </button>
                <button id="cancel-delete" class="px-4 py-2 bg-gray-300 text-gray-900 text-base font-medium rounded-md w-24 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Anulează
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal pentru subscriptions -->
<div id="subscription-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Atașează Abonament</h3>
                <button onclick="hideSubscriptionModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div id="plans-container" class="mb-6">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Selectează Planul:</h4>
                <!-- Plans will be loaded here -->
            </div>

            <div class="flex justify-end space-x-3">
                <button onclick="hideSubscriptionModal()" 
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Anulează
                </button>
                <button onclick="createSubscription()" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                    Creează Abonament
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Definim funcțiile global pentru a evita erorile
window.showSubscriptionModal = function(userId) {
    console.log('Deschid modal pentru user:', userId);
    
    // Simulez încărcarea planurilor
    const plansContainer = document.getElementById('plans-container');
    plansContainer.innerHTML = `
        <h4 class="text-sm font-medium text-gray-700 mb-3">Selectează Planul:</h4>
        <div class="space-y-2">
            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50">
                <input type="radio" name="plan" value="1" class="mr-3">
                <div>
                    <div class="font-medium">Plan Basic</div>
                    <div class="text-sm text-gray-500">29.99 RON/lună</div>
                </div>
            </label>
            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50">
                <input type="radio" name="plan" value="2" class="mr-3">
                <div>
                    <div class="font-medium">Plan Premium</div>
                    <div class="text-sm text-gray-500">59.99 RON/lună</div>
                </div>
            </label>
            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50">
                <input type="radio" name="plan" value="3" class="mr-3">
                <div>
                    <div class="font-medium">Plan Enterprise</div>
                    <div class="text-sm text-gray-500">99.99 RON/lună</div>
                </div>
            </label>
        </div>
    `;
    
    document.getElementById('subscription-modal').classList.remove('hidden');
};

window.hideSubscriptionModal = function() {
    document.getElementById('subscription-modal').classList.add('hidden');
};

window.createSubscription = function() {
    const selectedPlan = document.querySelector('input[name="plan"]:checked');
    if (!selectedPlan) {
        alert('Te rog selectează un plan!');
        return;
    }
    
    // Obținem user ID din modal
    const userId = {{ $user->id }};
    const planId = selectedPlan.value;
    
    // Pregătim datele pentru submit
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('user_id', userId);
    formData.append('subscription_plan_id', planId);
    formData.append('start_date', new Date().toISOString().split('T')[0]);
    formData.append('billing_cycle', 'monthly');
    formData.append('status', 'active');
    
    // Dezactivăm butonul pentru a preveni clickuri multiple
    const createButton = event.target;
    createButton.disabled = true;
    createButton.textContent = 'Se creează...';
    
    // Trimitem request-ul - încerc mai multe rute posibile
    const possibleRoutes = [
        '/superadmin/subscriptions',
        '/subscriptions', 
        '/admin/subscriptions'
    ];
    
    let routeToUse = '/subscriptions'; // default
    
    fetch(routeToUse, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.text(); // Prima dată text, apoi vom vedea ce primim
    })
    .then(data => {
        console.log('Response:', data);
        
        // Afișăm mesaj de succes
        showNotification('Abonament creat cu succes!', 'success');
        hideSubscriptionModal();
        
        // Refresh pagina după 2 secunde
        setTimeout(() => {
            location.reload();
        }, 2000);
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('A apărut o eroare la crearea abonamentului: ' + error.message, 'error');
        
        // Reactivăm butonul
        createButton.disabled = false;
        createButton.textContent = 'Creează Abonament';
    });
};

// Funcție pentru notificări
window.showNotification = function(message, type = 'info') {
    const notification = document.createElement('div');
    const bgColor = {
        'success': 'bg-green-500',
        'error': 'bg-red-500',
        'warning': 'bg-yellow-500',
        'info': 'bg-blue-500'
    }[type] || 'bg-blue-500';

    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg max-w-sm ${bgColor} text-white transform transition-all duration-300`;
    notification.innerHTML = `
        <div class="flex items-center">
            <span class="flex-1">${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                ✕
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove după 5 secunde
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
};

// Funcții pentru alte acțiuni (placeholder)
window.toggleUserStatus = function(userId) {
    alert('Funcționalitate toggle status - în dezvoltare');
};

window.changeUserRole = function(userId, role) {
    alert('Funcționalitate change role - în dezvoltare');
};

window.deleteUser = function(userId, userName) {
    if (confirm(`Ștergi utilizatorul ${userName}?`)) {
        alert('Funcționalitate delete - în dezvoltare');
    }
};

window.editSubscription = function(id) {
    alert('Funcționalitate edit subscription - în dezvoltare');
};

window.cancelSubscription = function(id) {
    alert('Funcționalitate cancel subscription - în dezvoltare');
};

console.log('JavaScript loaded successfully!');
</script>

@endsection