<?php

namespace App\Models;

use App\Models\Supir;
use Illuminate\Database\Eloquent\Model;

class Muatan extends Model
{
    protected $table = 'muatan';

    protected $primaryKey = 'id_muatan';

    protected $fillable = [
        'id_supir',
        'tonase_muat',
        'tonase_bongkar',
        'susut',
        'biaya_dropdown',
        'rute',
        'tanggal_muatan',
        'ongkos_angkut',
    ];

    protected $casts = [
        'tanggal_muatan' => 'date',
    ];

    public function supir()
    {
        return $this->belongsTo(Supir::class, 'id_supir', 'id_supir');
    }
}
