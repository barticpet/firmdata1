@extends('layouts.app')

@section('title', 'Editare Utilizator')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Editare Utilizator</h1>
                    <p class="mt-2 text-sm text-gray-600">Modifică informațiile pentru {{ $user->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('superadmin.users.show', $user) }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Vizualizează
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

        <!-- User Info Card -->
        <div class="bg-white shadow rounded-lg mb-6 p-6">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <div class="h-16 w-16 rounded-full bg-gray-300 flex items-center justify-center">
                        <span class="text-xl font-medium text-gray-700">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-medium text-gray-900">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    <div class="flex items-center space-x-4 mt-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $user->role_badge_color }}">
                            {{ $user->role_display }}
                        </span>
                        <span class="inline-flex items-center text-sm {{ $user->status_color }}">
                            <svg class="w-2 h-2 mr-1.5" fill="currentColor" viewBox="0 0 8 8">
                                <circle cx="4" cy="4" r="3" />
                            </svg>
                            {{ $user->status_text }}
                        </span>
                        <span class="text-sm text-gray-500">
                            Creat: {{ $user->formatted_created_at }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerts for restrictions -->
        @if($user->id === auth()->id())
        <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Atenție</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <p>Editezi propriul cont. Modificările rolului sau statusului nu vor fi permise pentru siguranță.</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Erori de validare -->
        @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Erori de validare:</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Formular -->
        <div class="bg-white shadow rounded-lg">
            <form method="POST" action="{{ route('superadmin.users.update', $user) }}" class="space-y-6 p-6">
                @csrf
                @method('PUT')
                
                <!-- Informații de bază -->
                <div class="border-b border-gray-200 pb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Informații de Bază</h3>
                        <span class="text-sm text-gray-500">ID: {{ $user->id }}</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nume -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nume Complet <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('name') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                Adresă Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   value="{{ old('email', $user->email) }}"
                                   required
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('email') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Parolă (opțional) -->
                <div class="border-b border-gray-200 pb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Schimbare Parolă</h3>
                        <label class="inline-flex items-center">
                            <input type="checkbox" id="change-password" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-600">Vreau să schimb parola</span>
                        </label>
                    </div>
                    
                    <div id="password-fields" class="hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Parolă nouă -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                    Parolă Nouă
                                </label>
                                <div class="relative">
                                    <input type="password" 
                                           name="password" 
                                           id="password" 
                                           minlength="8"
                                           class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('password') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror pr-10"
                                           placeholder="Lasă gol pentru a păstra parola actuală">
                                    <button type="button" 
                                            onclick="togglePassword('password')"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirmare parolă -->
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                    Confirmă Parola Nouă
                                </label>
                                <div class="relative">
                                    <input type="password" 
                                           name="password_confirmation" 
                                           id="password_confirmation" 
                                           minlength="8"
                                           class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                           placeholder="Confirmă parola nouă">
                                    <button type="button" 
                                            onclick="togglePassword('password_confirmation')"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Password strength indicator -->
                        <div id="password-strength" class="mt-4 hidden">
                            <div class="flex items-center space-x-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                    <div id="password-strength-bar" class="h-2 rounded-full transition-all duration-300 bg-red-500" style="width: 0%"></div>
                                </div>
                                <span id="password-strength-text" class="text-xs text-gray-600">Slabă</span>
                            </div>
                        </div>
                        
                        <p class="mt-2 text-xs text-gray-500">
                            Lasă câmpurile goale dacă nu vrei să schimbi parola. Parola nouă trebuie să aibă cel puțin 8 caractere.
                        </p>
                    </div>
                </div>

                <!-- Permisiuni și Status -->
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Permisiuni și Status</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Rol -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                                Rol <span class="text-red-500">*</span>
                            </label>
                            <select name="role" 
                                    id="role" 
                                    required
                                    {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                    class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('role') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror {{ $user->id === auth()->id() ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                @foreach($roles as $roleValue => $roleLabel)
                                    <option value="{{ $roleValue }}" {{ old('role', $user->role) === $roleValue ? 'selected' : '' }}>
                                        {{ $roleLabel }}
                                    </option>
                                @endforeach
                            </select>
                            @if($user->id === auth()->id())
                                <input type="hidden" name="role" value="{{ $user->role }}">
                                <p class="mt-1 text-xs text-yellow-600">Nu poți să îți schimbi propriul rol pentru siguranță</p>
                            @endif
                            @error('role')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            
                            <!-- Role descriptions -->
                            <div id="role-descriptions" class="mt-2 text-xs text-gray-500">
                                <div id="role-user" class="hidden">Accesul de bază la platforma FirmData</div>
                                <div id="role-admin" class="hidden">Poate gestiona utilizatorii și abonamentele</div>
                                <div id="role-superadmin" class="hidden">Acces complet la toate funcționalitățile administrative</div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Status Cont</label>
                            <div class="flex items-center">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" 
                                       name="is_active" 
                                       id="is_active" 
                                       value="1"
                                       {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                       {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                       class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 {{ $user->id === auth()->id() ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                <label for="is_active" class="ml-2 text-sm text-gray-700">
                                    Cont activ (utilizatorul se poate loga)
                                </label>
                            </div>
                            @if($user->id === auth()->id())
                                <input type="hidden" name="is_active" value="1">
                                <p class="mt-1 text-xs text-yellow-600">Nu poți să te dezactivezi pe tine însuți</p>
                            @else
                                <p class="mt-1 text-xs text-gray-500">
                                    Dacă este debifat, utilizatorul nu se va putea loga în sistem
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Informații suplimentare -->
                <div class="pb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informații Suplimentare</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-sm font-medium text-gray-500">Data creării</div>
                            <div class="mt-1 text-sm text-gray-900">{{ $user->formatted_created_at }}</div>
                            <div class="text-xs text-gray-500">{{ $user->account_age_days }} zile în urmă</div>
                        </div>
                        
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-sm font-medium text-gray-500">Email verificat</div>
                            <div class="mt-1 flex items-center">
                                @if($user->email_verified_at)
                                    <svg class="w-4 h-4 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-sm text-green-600">Verificat</span>
                                @else
                                    <svg class="w-4 h-4 text-red-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-sm text-red-600">Neverificat</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-sm font-medium text-gray-500">Ultima conectare</div>
                            <div class="mt-1 text-sm text-gray-900">
                                {{ $user->last_login_at ? $user->last_login_at->format('d.m.Y H:i') : 'Niciodată' }}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions for email verification -->
                    @if(!$user->email_verified_at)
                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-yellow-800">Email neverificat</h4>
                                <p class="text-sm text-yellow-700">Utilizatorul nu și-a verificat adresa de email.</p>
                            </div>
                            <div class="flex space-x-2">
                                <button type="button" 
                                        onclick="markEmailAsVerified({{ $user->id }})"
                                        class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-yellow-700 bg-yellow-100 hover:bg-yellow-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                    Marchează ca verificat
                                </button>
                                <button type="button" 
                                        onclick="resendVerificationEmail({{ $user->id }})"
                                        class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Retrimite email verificare
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <div class="flex space-x-3">
                        @if($user->canBeDeleted())
                        <button type="button" 
                                onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')"
                                class="inline-flex items-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Șterge utilizator
                        </button>
                        @endif
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('superadmin.users.index') }}" 
                           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Anulează
                        </a>
                        
                        <button type="button" 
                                onclick="resetForm()"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Resetează
                        </button>
                        
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Salvează modificările
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal pentru ștergere (refolosim din index) -->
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

@push('scripts')
<script>
// CSRF Token
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const button = field.nextElementSibling;
    const icon = button.querySelector('svg');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
    } else {
        field.type = 'password';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
    }
}

// Toggle password fields visibility
document.getElementById('change-password').addEventListener('change', function() {
    const passwordFields = document.getElementById('password-fields');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('password_confirmation');
    
    if (this.checked) {
        passwordFields.classList.remove('hidden');
        passwordInput.required = true;
        confirmPasswordInput.required = true;
    } else {
        passwordFields.classList.add('hidden');
        passwordInput.required = false;
        confirmPasswordInput.required = false;
        passwordInput.value = '';
        confirmPasswordInput.value = '';
        document.getElementById('password-strength').classList.add('hidden');
    }
});

// Reset form
function resetForm() {
    if (confirm('Ești sigur că vrei să resetezi formularul? Toate modificările nesalvate vor fi pierdute.')) {
        // Reset to original values
        document.getElementById('name').value = '{{ $user->name }}';
        document.getElementById('email').value = '{{ $user->email }}';
        document.getElementById('role').value = '{{ $user->role }}';
        document.getElementById('is_active').checked = {{ $user->is_active ? 'true' : 'false' }};
        
        // Reset password fields
        document.getElementById('change-password').checked = false;
        document.getElementById('password-fields').classList.add('hidden');
        document.getElementById('password').value = '';
        document.getElementById('password_confirmation').value = '';
        document.getElementById('password-strength').classList.add('hidden');
        
        updateRoleDescription();
    }
}

// Role description updates
document.getElementById('role').addEventListener('change', function() {
    updateRoleDescription();
});

function updateRoleDescription() {
    const role = document.getElementById('role').value;
    const descriptions = document.querySelectorAll('#role-descriptions > div');
    
    descriptions.forEach(desc => desc.classList.add('hidden'));
    
    if (role) {
        const targetDesc = document.getElementById(`role-${role}`);
        if (targetDesc) {
            targetDesc.classList.remove('hidden');
        }
    }
}

// Password strength indicator
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strengthIndicator = document.getElementById('password-strength');
    const strengthBar = document.getElementById('password-strength-bar');
    const strengthText = document.getElementById('password-strength-text');
    
    if (password.length === 0) {
        strengthIndicator.classList.add('hidden');
        return;
    }
    
    strengthIndicator.classList.remove('hidden');
    
    let strength = 0;
    let strengthLabel = 'Foarte Slabă';
    let strengthColor = 'bg-red-500';
    
    // Length check
    if (password.length >= 8) strength += 1;
    if (password.length >= 12) strength += 1;
    
    // Character variety checks
    if (/[a-z]/.test(password)) strength += 1;
    if (/[A-Z]/.test(password)) strength += 1;
    if (/[0-9]/.test(password)) strength += 1;
    if (/[^A-Za-z0-9]/.test(password)) strength += 1;
    
    // Determine strength level
    if (strength >= 5) {
        strengthLabel = 'Foarte Puternică';
        strengthColor = 'bg-green-500';
    } else if (strength >= 4) {
        strengthLabel = 'Puternică';
        strengthColor = 'bg-green-400';
    } else if (strength >= 3) {
        strengthLabel = 'Medie';
        strengthColor = 'bg-yellow-500';
    } else if (strength >= 2) {
        strengthLabel = 'Slabă';
        strengthColor = 'bg-orange-500';
    }
    
    const percentage = Math.min((strength / 6) * 100, 100);
    
    strengthBar.style.width = percentage + '%';
    strengthBar.className = `h-2 rounded-full transition-all duration-300 ${strengthColor}`;
    strengthText.textContent = strengthLabel;
});

// Delete user functionality
let userToDelete = null;

function deleteUser(userId, userName) {
    userToDelete = userId;
    document.getElementById('delete-message').textContent = 
        `Ești sigur că vrei să ștergi utilizatorul "${userName}"? Această acțiune nu poate fi anulată și va șterge și toate abonamentele asociate.`;
    document.getElementById('delete-modal').classList.remove('hidden');
}

document.getElementById('confirm-delete').addEventListener('click', function() {
    if (userToDelete) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/superadmin/users/${userToDelete}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="${csrfToken}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    }
});

document.getElementById('cancel-delete').addEventListener('click', function() {
    document.getElementById('delete-modal').classList.add('hidden');
    userToDelete = null;
});

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    const deleteModal = document.getElementById('delete-modal');
    if (event.target === deleteModal) {
        deleteModal.classList.add('hidden');
        userToDelete = null;
    }
});

// Email verification functions
async function markEmailAsVerified(userId) {
    if (!confirm('Ești sigur că vrei să marchezi email-ul ca verificat?')) {
        return;
    }
    
    try {
        const response = await fetch(`/superadmin/users/${userId}/verify-email`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        const data = await response.json();
        
        if (response.ok && data.success) {
            showNotification(data.success, 'success');
            // Refresh page to show updated status
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(data.error || 'A apărut o eroare', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('A apărut o eroare de conectare', 'error');
    }
}

async function resendVerificationEmail(userId) {
    if (!confirm('Ești sigur că vrei să retrimite email-ul de verificare?')) {
        return;
    }
    
    try {
        const response = await fetch(`/superadmin/users/${userId}/resend-verification`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        const data = await response.json();
        
        if (response.ok && data.success) {
            showNotification(data.success, 'success');
        } else {
            showNotification(data.error || 'A apărut o eroare', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('A apărut o eroare de conectare', 'error');
    }
}

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    const bgColor = {
        'success': 'bg-green-500',
        'error': 'bg-red-500',
        'warning': 'bg-yellow-500',
        'info': 'bg-blue-500'
    }[type] || 'bg-blue-500';

    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg max-w-sm ${bgColor} text-white transform transition-all duration-300 translate-x-full`;
    notification.innerHTML = `
        <div class="flex items-center">
            <span class="flex-1">${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Trigger animation
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }
    }, 5000);
}

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('password_confirmation');
    const changePasswordChecked = document.getElementById('change-password').checked;
    
    if (changePasswordChecked) {
        if (passwordField.value !== confirmPasswordField.value) {
            e.preventDefault();
            showNotification('Parolele nu se potrivesc', 'error');
            return false;
        }
        
        if (passwordField.value.length < 8) {
            e.preventDefault();
            showNotification('Parola trebuie să aibă cel puțin 8 caractere', 'error');
            return false;
        }
    }
});

// Initialize role description
updateRoleDescription();
</script>
@endpush
@endsection