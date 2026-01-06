<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FirmaFinanciar extends Model
{
    protected $connection = 'external_mysql';
    protected $table = 'firma_financiar';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'firma_id', 'an', 'cifra_af', 'profit_net', 
        'datorie', 'nr_angajati', 'redo'
    ];

    protected $casts = [
        'firma_id' => 'integer',
        'an' => 'integer',
        'cifra_af' => 'integer',
        'profit_net' => 'float',
        'datorie' => 'integer',
        'nr_angajati' => 'integer',
        'redo' => 'integer',
        'updated_at' => 'datetime'
    ];

    // Relația cu firma
    public function firma(): BelongsTo
    {
        return $this->belongsTo(Firma::class, 'firma_id', 'firma_id');
    }

    // Formatează cifra de afaceri
    public function getFormattedCifraAfAttribute(): string
    {
        return number_format($this->cifra_af, 0, ',', '.') . ' RON';
    }

    // Calculează marja de profit
    public function getProfitMarginAttribute(): float
    {
        if ($this->cifra_af == 0) return 0;
        return round(($this->profit_net / $this->cifra_af) * 100, 2);
    }
}