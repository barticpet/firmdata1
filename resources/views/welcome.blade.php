@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex flex-col items-center justify-center p-8">
    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-32 h-32 mb-6">
    <h1 class="text-4xl font-bold text-red-700 mb-2">NextCall România</h1>
    <p class="text-lg text-gray-700 mb-6 text-center max-w-xl">
        Platformă completă de acces la informații actualizate despre firmele din România. Ușor de folosit, rapid și prietenos.
    </p>
    <a href="#demo" class="bg-transparent border border-red-700 text-red-700 px-6 py-3 rounded-lg hover:bg-red-700 hover:text-white transition">Vezi Demo</a>

    <div id="demo" class="mt-16 w-full max-w-md bg-white text-gray-800 p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-semibold mb-4 text-center">Demo Rapid</h2>
        <form method="GET" action="{{ route('cui.search') }}" class="flex space-x-2">
            <input type="text" name="cui" placeholder="Introdu CUI" class="w-full border border-gray-300 rounded-lg px-4 py-2">
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Caută</button>
        </form>
    </div>
</div>
@endsection
