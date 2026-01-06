@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editează Abonament</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('subscriptions.update', $subscription->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="user_id">Utilizator</label>
            <select name="user_id" id="user_id" class="form-control" required>
                <option value="">Selectează utilizator</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ ($subscription->user_id == $user->id) ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="type">Tip abonament</label>
            <input type="text" name="type" id="type" class="form-control" value="{{ $subscription->type }}" required>
        </div>

        <div class="mb-3">
            <label for="start_date">Data început</label>
            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $subscription->start_date }}" required>
        </div>

        <div class="mb-3">
            <label for="end_date">Data sfârșit</label>
            <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $subscription->end_date }}" required>
        </div>

        <div class="mb-3">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control" required>
                <option value="active" {{ $subscription->status == 'active' ? 'selected' : '' }}>Activ</option>
                <option value="inactive" {{ $subscription->status == 'inactive' ? 'selected' : '' }}>Inactiv</option>
                <option value="cancelled" {{ $subscription->status == 'cancelled' ? 'selected' : '' }}>Anulat</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizează</button>
        <a href="{{ route('subscriptions.index') }}" class="btn btn-secondary">Renunță</a>
    </form>
</div>
@endsection
