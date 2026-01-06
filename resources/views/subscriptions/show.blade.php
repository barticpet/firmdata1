@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalii Abonament</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $subscription->id }}</p>
            <p><strong>Utilizator:</strong> {{ $subscription->user->name }} ({{ $subscription->user->email }})</p>
            <p><strong>Tip:</strong> {{ $subscription->type }}</p>
            <p><strong>Perioadă:</strong> {{ $subscription->start_date }} - {{ $subscription->end_date }}</p>
            <p><strong>Status:</strong> {{ ucfirst($subscription->status) }}</p>
        </div>
    </div>

    <a href="{{ route('subscriptions.index') }}" class="btn btn-secondary mt-3">Înapoi la listă</a>
</div>
@endsection
