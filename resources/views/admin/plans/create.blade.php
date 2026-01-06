

<!-- CREATE.BLADE.PHP -->
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <nav class="flex items-center space-x-2 text-sm text-slate-600 mb-4">
                <a href="{{ route('admin.plans.index') }}" class="hover:text-blue-600 transition-colors">Planuri</a>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/>
                </svg>
                <span class="text-slate-900 font-medium">Plan nou</span>
            </nav>
            <h1 class="text-3xl font-bold text-slate-900">
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Creează un plan de abonament
                </span>
            </h1>
            <p class="text-slate-600 mt-2">Definește un nou plan cu prețuri și beneficii pentru utilizatori</p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <form method="POST" action="{{ route('admin.plans.store') }}" class="p-8 space-y-8">
                @csrf

                <!-- Plan Name -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-900">
                        Nume plan
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           class="w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('name') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                           placeholder="Ex: Plan Premium"
                           required>
                    @error('name') 
                        <p class="text-red-600 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                            </svg>
                            {{ $message }}
                        </p> 
                    @enderror
                </div>

                <!-- Pricing -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-900">
                            Preț lunar
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   step="0.01" 
                                   name="price_monthly" 
                                   value="{{ old('price_monthly') }}" 
                                   class="w-full px-4 py-3 pr-12 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('price_monthly') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                                   placeholder="29.99"
                                   required>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-slate-500 text-sm">€</span>
                            </div>
                        </div>
                        @error('price_monthly') 
                            <p class="text-red-600 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                                </svg>
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-900">
                            Preț anual
                            <span class="text-slate-500 text-xs">(opțional - economie)</span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   step="0.01" 
                                   name="price_yearly" 
                                   value="{{ old('price_yearly') }}" 
                                   class="w-full px-4 py-3 pr-12 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('price_yearly') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                                   placeholder="299.99">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-slate-500 text-sm">€</span>
                            </div>
                        </div>
                        @error('price_yearly') 
                            <p class="text-red-600 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                                </svg>
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>
                </div>

                <!-- Currency & Trial -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-900">
                            Valută
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="currency" 
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('currency') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
                            <option value="EUR" {{ old('currency', 'EUR') == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                            <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                            <option value="RON" {{ old('currency') == 'RON' ? 'selected' : '' }}>RON (lei)</option>
                        </select>
                        @error('currency') 
                            <p class="text-red-600 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                                </svg>
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-900">
                            Zile trial
                            <span class="text-slate-500 text-xs">(0 pentru fără trial)</span>
                        </label>
                        <input type="number" 
                               name="trial_days" 
                               value="{{ old('trial_days', 0) }}" 
                               min="0"
                               max="365"
                               class="w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('trial_days') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                               placeholder="14">
                        @error('trial_days') 
                            <p class="text-red-600 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                                </svg>
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>
                </div>

                <!-- Features -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-900">
                        Beneficii planului
                        <span class="text-slate-500 text-xs">(un beneficiu pe linie)</span>
                    </label>
                    <textarea name="features[]" 
                              rows="6" 
                              class="w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none @error('features') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                              placeholder="Export PDF&#10;Suport prioritar&#10;Căutări nelimitate&#10;Acces la API&#10;Rapoarte personalizate&#10;Integrări avansate">{{ old('features.0') }}</textarea>
                    @error('features') 
                        <p class="text-red-600 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                            </svg>
                            {{ $message }}
                        </p> 
                    @enderror
                    <p class="text-sm text-slate-500">Introduceți fiecare beneficiu pe o linie separată</p>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-slate-200">
                    <button type="submit" 
                            class="flex-1 sm:flex-none inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl shadow-lg hover:from-blue-700 hover:to-blue-800 focus:ring-4 focus:ring-blue-200 transform hover:scale-105 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Salvează planul
                    </button>
                    <a href="{{ route('admin.plans.index') }}" 
                       class="flex-1 sm:flex-none inline-flex items-center justify-center px-8 py-3 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 focus:ring-4 focus:ring-slate-200 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Anulează
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
