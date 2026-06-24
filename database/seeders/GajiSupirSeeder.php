<?php

namespace Database\Seeders;

use App\Models\GajiSupir;
use App\Models\Trip;
use Illuminate\Database\Seeder;

class GajiSupirSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            ['id_supir' => 1, 'bulan' => 5, 'tahun' => 2026, 'tanggal_bayar' => '2026-05-28'],
            ['id_supir' => 2, 'bulan' => 5, 'tahun' => 2026, 'tanggal_bayar' => null],
            ['id_supir' => 3, 'bulan' => 5, 'tahun' => 2026, 'tanggal_bayar' => null],
        ];

        foreach ($records as $record) {
            $trips = Trip::query()
                ->where('id_supir', $record['id_supir'])
                ->whereYear('tanggal_trip', $record['tahun'])
                ->whereMonth('tanggal_trip', $record['bulan'])
                ->where('status_trip', 'selesai')
                ->get();

            GajiSupir::updateOrCreate(
                [
                    'id_supir' => $record['id_supir'],
                    'bulan' => $record['bulan'],
                    'tahun' => $record['tahun'],
                ],
                [
                    'jumlah_trip' => $trips->count(),
                    'total_gaji' => $trips->sum('biaya_trip'),
                    'tanggal_bayar' => $record['tanggal_bayar'],
                ]
            );
        }
    }
}
