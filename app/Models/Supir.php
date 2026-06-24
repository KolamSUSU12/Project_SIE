<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supir extends Model
{
    protected $table = 'supir';

    protected $primaryKey = 'id_supir';

    protected $fillable = [
        'nama_supir',
        'no_hp',
        'alamat',
        'nomor_polisi',
        'kapasitas_truk',
        'status',
    ];

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class, 'id_supir', 'id_supir');
    }

    public function gajiSupir(): HasMany
    {
        return $this->hasMany(GajiSupir::class, 'id_supir', 'id_supir');
    }
}
