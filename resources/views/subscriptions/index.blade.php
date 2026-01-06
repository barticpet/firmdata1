@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Abonamente</h1>

    <a href="{{ route('subscriptions.create') }}" class="btn btn-primary mb-3">Adaugă Abonament Nou</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilizator</th>
                <th>Tip</th>
                <th>Perioadă</th>
                <th>Status</th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($subscriptions as $sub)
            <tr>
                <td>{{ $sub->id }}</td>
                <td>{{ $sub->user->name }}</td>
                <td>{{ $sub->type }}</td>
                <td>{{ $sub->start_date }} - {{ $sub->end_date }}</td>
                <td>{{ ucfirst($sub->status) }}</td>
                <td>
                    <a href="{{ route('subscriptions.show', $sub->id) }}" class="btn btn-info btn-sm">Vizualizează</a>
                    <a href="{{ route('subscriptions.edit', $sub->id) }}" class="btn btn-warning btn-sm">Editează</a>
                    <form action="{{ route('subscriptions.destroy', $sub->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Sigur ștergi?')" type="submit" class="btn btn-danger btn-sm">Șterge</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $subscriptions->links() }}
</div>
@endsection
