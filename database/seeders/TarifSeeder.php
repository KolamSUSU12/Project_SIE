<?php

namespace Database\Seeders;

use App\Models\Tarif;
use Illuminate\Database\Seeder;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        $asal = 'Seimangke';

        // Hapus semua tarif lama dan buat ulang hanya dua rute utama.
        Tarif::query()->delete();

        $tarifs = [
            [
                'tujuan' => 'Belawan',
                'tarif_perjalanan' => 0,
                'keterangan' => 'Tarif khusus per trip: 26-27 ton = Rp 1.700.000, 28-29 ton = Rp 1.800.000, 30-31 ton = Rp 1.900.000',
            ],
            [
                'tujuan' => 'Kuwala Tanjung',
                'tarif_perjalanan' => 0,
                'keterangan' => 'Tarif khusus per trip: 26-27 ton = Rp 800.000, 28-29 ton = Rp 850.000, 30-31 ton = Rp 900.000',
            ],
        ];

        foreach ($tarifs as $tarif) {
            Tarif::create([
                'asal' => $asal,
                'tujuan' => $tarif['tujuan'],
                'tarif_perjalanan' => $tarif['tarif_perjalanan'],
                'keterangan' => $tarif['keterangan'],
            ]);
        }
    }
}
