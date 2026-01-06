<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price_monthly',
        'price_yearly',
        'currency',
        'trial_days',
        'features',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    public function getFormattedPriceMonthly()
    {
        return number_format($this->price_monthly, 2) . ' ' . $this->currency;
    }

    public function getFormattedPriceYearly()
    {
        return number_format($this->price_yearly, 2) . ' ' . $this->currency;
    }
}

