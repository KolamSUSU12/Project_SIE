<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GajiSupir extends Model
{
    protected $table = 'gaji_supir';

    protected $primaryKey = 'id_gaji';

    protected $fillable = [
        'id_supir',
        'bulan',
        'tahun',
        'jumlah_trip',
        'total_gaji',
        'tanggal_bayar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
            'total_gaji' => 'decimal:2',
        ];
    }

    public function supir(): BelongsTo
    {
        return $this->belongsTo(Supir::class, 'id_supir', 'id_supir');
    }

    public static function namaBulan(int $bulan): string
    {
        $nama = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $nama[$bulan] ?? (string) $bulan;
    }
}
