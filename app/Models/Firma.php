<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Firma extends Model
{
    protected $connection = 'external_mysql';  // Conexiunea la baza externă
    protected $table = 'firma';
    protected $primaryKey = 'firma_id';
    
    protected $fillable = [
        'nume', 'judet', 'localitate', 'adresa', 'numar', 'cui', 
        'activitate', 'cifra_afaceri', 'nume_contact', 'retea_contact',
        'telefon', 'mobil', 'mobil2', 'email', 'nume_mobil', 
        'nr_simuri', 'factura', 'data_final', 'obs', 'web', 'active', 'stare'
    ];

    protected $casts = [
        'cifra_afaceri' => 'integer',
        'nr_simuri' => 'integer',
        'nr_simuri2' => 'integer',
        'factura' => 'float',
        'factura2' => 'float',
        'data_final' => 'date',
        'data_final2' => 'date',
        'active' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relația cu datele financiare
    public function dateFinanciare(): HasMany
    {
        return $this->hasMany(FirmaFinanciar::class, 'firma_id', 'firma_id');
    }

    // Obține cel mai recent an financiar
    public function getLatestFinancialDataAttribute()
    {
        return $this->dateFinanciare()->orderBy('an', 'desc')->first();
    }

    // Verifică dacă firma e activă
    public function isActive(): bool
    {
        return $this->active === '1';
    }

    // Formatează CUI-ul
    public function getFormattedCuiAttribute(): string
    {
        return 'RO' . $this->cui;
    }

    // Scope pentru firme active
    public function scopeActive($query)
    {
        return $query->where('active', '1');
    }

    // Scope pentru căutare după nume
    public function scopeSearchByName($query, $name)
    {
        return $query->where('nume', 'LIKE', "%{$name}%");
    }

    // Scope pentru județ
    public function scopeByJudet($query, $judet)
    {
        return $query->where('judet', $judet);
    }
}