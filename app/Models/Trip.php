<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $table = 'trip';

    protected $primaryKey = 'id_trip';

    protected $fillable = [
        'id_supir',
        'id_tarif',
        'tanggal_trip',
        'tanggal_mulai',
        'tanggal_selesai',
        'muatan',
        'berat_muatan_kg',
        'biaya_trip',
        'status_trip',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_trip' => 'date',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'biaya_trip' => 'decimal:2',
            'berat_muatan_kg' => 'integer',
        ];
    }

    public function supir(): BelongsTo
    {
        return $this->belongsTo(Supir::class, 'id_supir', 'id_supir');
    }

    public function tarif(): BelongsTo
    {
        return $this->belongsTo(Tarif::class, 'id_tarif', 'id_tarif');
    }

    public function biayaOperasional(): HasMany
    {
        return $this->hasMany(BiayaOperasional::class, 'id_trip', 'id_trip');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'id_trip', 'id_trip');
    }
}
