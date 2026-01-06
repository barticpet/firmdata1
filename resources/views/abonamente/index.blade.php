@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4">Alege un plan de abonament</h2>
    <div class="row">
        @foreach($plans as $plan)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body text-center">
                        <h4 class="card-title">{{ $plan->name }}</h4>
                        <p class="card-text">{{ $plan->price_monthly }} {{ $plan->currency }}/lună</p>
                        @if($plan->price_yearly)
                            <p class="text-muted small">sau {{ $plan->price_yearly }} {{ $plan->currency }}/an</p>
                        @endif
                        @if($plan->trial_days > 0)
                            <span class="badge bg-success mb-2">{{ $plan->trial_days }} zile trial</span>
                        @endif
                        @if($plan->features)
                            <ul class="list-group list-group-flush mb-3">
                                @foreach(json_decode($plan->features) as $feature)
                                    <li class="list-group-item">{{ $feature }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <a href="{{ route('register') }}" class="btn btn-primary">Începe acum</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
