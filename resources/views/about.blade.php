@extends('layouts.guest')

@section('content')
<div class="bg-white text-gray-800 min-h-screen py-16 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-12">
            <img src="{{ asset('images/logo.jpeg') }}" alt="NextCall Romania" class="w-24 h-24 mx-auto mb-4 rounded-full shadow-md">
            <h1 class="text-4xl font-bold mb-2">Despre NextCall România</h1>
            <p class="text-gray-600 text-lg">
                Informațiile potrivite, la momentul potrivit.
            </p>
        </div>

        <div class="space-y-10 text-lg leading-relaxed">
            <p>
                <strong>NextCall România</strong> este o platformă digitală dedicată accesului rapid și transparent la informații despre companiile din România.
                Cu o interfață intuitivă și date actualizate, oferim uneltele necesare pentru a lua decizii informate, fie că ești antreprenor, consultant sau parte dintr-o echipă de vânzări.
            </p>

            <p>
                Scopul nostru este să simplificăm accesul la:
                <ul class="list-disc ml-6 mt-2 text-gray-700">
                    <li>Date esențiale despre firme (nume, CUI, status)</li>
                    <li>Starea abonamentelor și expirări</li>
                    <li>Istoric activitate și statistici relevante</li>
                </ul>
            </p>

            <p>
                Platforma este construită pe tehnologii moderne (Laravel, TailwindCSS, Livewire) și respectă standarde de securitate și performanță ridicate. Ne dorim ca fiecare utilizator să simtă că are control total asupra informațiilor căutate — simplu, sigur, eficient.
            </p>

            <p>
                În spatele platformei se află o echipă pasionată de tehnologie și eficiență în business. NextCall nu este doar un instrument, ci un partener digital de încredere.
            </p>

            <p>
                <span class="font-semibold">Ești gata să începi?</span> <br>
                <a href="{{ route('login') }}" class="text-red-600 font-medium hover:underline">Autentifică-te în platformă</a> și descoperă puterea datelor inteligente.
            </p>
        </div>

        <div class="mt-16 text-center text-sm text-gray-500">
            &copy; {{ now()->year }} NextCall România — Toate drepturile rezervate.
        </div>
    </div>
</div>
@endsection
