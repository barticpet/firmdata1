@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-red-600 to-red-800 text-white flex flex-col items-center justify-center p-6">
    <img src="{{ asset('images/logo.jpeg') }}" alt="NextCall Romania" class="w-32 h-32 rounded-full shadow-lg mb-4">

    <h1 class="text-4xl font-bold text-center mb-2">Acces Rapid la Informații Despre Firmele din România</h1>
    <p class="text-lg text-center max-w-2xl mb-8 text-white/80">
        Platforma NextCall îți oferă date esențiale despre companii: identificare rapidă, abonați, expirări și statistici — totul într-un singur loc.
    </p>

    <a href="{{ route('login') }}" class="bg-white text-red-700 font-semibold px-6 py-3 rounded-full hover:bg-gray-100 transition">
        Intră în platformă
    </a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12 w-full max-w-4xl text-left">
        <div class="bg-white/10 rounded-xl p-6 backdrop-blur shadow-md">
            <i data-lucide="search" class="w-6 h-6 mb-2 text-white"></i>
            <h3 class="text-xl font-semibold">Căutare Firmă</h3>
            <p class="text-sm opacity-80">Găsește rapid orice companie după CUI, denumire sau alte criterii.</p>
        </div>
        <div class="bg-white/10 rounded-xl p-6 backdrop-blur shadow-md">
            <i data-lucide="bar-chart" class="w-6 h-6 mb-2 text-white"></i>
            <h3 class="text-xl font-semibold">Statistici Smart</h3>
            <p class="text-sm opacity-80">Analiză automată a abonamentelor, expirărilor și conturilor active.</p>
        </div>
        <div class="bg-white/10 rounded-xl p-6 backdrop-blur shadow-md">
            <i data-lucide="shield-check" class="w-6 h-6 mb-2 text-white"></i>
            <h3 class="text-xl font-semibold">Date Sigure</h3>
            <p class="text-sm opacity-80">Informații mereu actualizate, securizate și disponibile 24/7.</p>
        </div>
    </div>

    <footer class="mt-16 text-xs text-white/60">
        &copy; {{ now()->year }} NextCall Romania — Toate drepturile rezervate.
    </footer>
</div>
@endsection
