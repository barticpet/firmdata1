<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        SubscriptionPlan::truncate(); // curățăm tabela (opțional)

        SubscriptionPlan::create([
            'name' => 'Basic',
            'price_monthly' => 9.99,
            'price_yearly' => 99.99,
            'currency' => 'EUR',
            'trial_days' => 7,
            'features' => json_encode(['Până la 10 firme', 'Export PDF', 'Suport email']),
        ]);

        SubscriptionPlan::create([
            'name' => 'Pro',
            'price_monthly' => 19.99,
            'price_yearly' => 199.99,
            'currency' => 'EUR',
            'trial_days' => 14,
            'features' => json_encode(['Firme nelimitate', 'Export Excel + PDF', 'Suport prioritar', 'Statistici avansate']),
        ]);
    }
}

