@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-10 px-4">
    <h1 class="text-2xl font-semibold text-gray-800 mb-6">Abonare utilizator: {{ $user->name }}</h1>

    <form method="POST" action="{{ route('admin.subscriptions.store') }}" class="space-y-6">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user->id }}">

        <div>
            <label class="block font-medium text-gray-700">Selectează plan</label>
            <select name="subscription_plan_id" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm" required>
                <option value="">-- Alege un plan --</option>
                @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}">{{ $plan->name }} - €{{ $plan->price_monthly }} / lună</option>
                @endforeach
            </select>
            @error('subscription_plan_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.plans.index') }}" class="px-4 py-2 text-gray-700 hover:underline">Anulează</a>
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-xl hover:bg-green-700">Abonează</button>
        </div>
    </form>
</div>
@endsection
