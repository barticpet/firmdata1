@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Alege un plan de abonament</h1>

    <div class="row justify-content-center">
        <!-- Gratuit -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center shadow">
                <div class="card-header bg-light fw-bold">Gratuit</div>
                <div class="card-body">
                    <h2 class="card-title display-6">0 RON</h2>
                    <p class="card-text">Acces de bază pentru testare</p>
                    <a href="{{ route('register', ['plan' => 'gratuit']) }}" class="btn btn-outline-primary mt-3">Înregistrează-te</a>
                </div>
            </div>
        </div>

        <!-- Premium -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center shadow border-primary">
                <div class="card-header bg-primary text-white position-relative">
                    Premium
                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">Recomandat</span>
                </div>
                <div class="card-body">
                    <h2 class="card-title display-6">99 RON</h2>
                    <p class="card-text">Acces complet la datele firmelor</p>
                    <a href="{{ route('register', ['plan' => 'premium']) }}" class="btn btn-primary mt-3">Înregistrează-te</a>
                </div>
            </div>
        </div>

        <!-- Business -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center shadow border-dark">
                <div class="card-header bg-dark text-white">Business</div>
                <div class="card-body">
                    <h2 class="card-title display-6">249 RON</h2>
                    <p class="card-text">Acces API + instrumente avansate</p>
                    <a href="{{ route('register', ['plan' => 'business']) }}" class="btn btn-dark mt-3">Înregistrează-te</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
