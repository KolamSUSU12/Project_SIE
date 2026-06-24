<?php

namespace Database\Seeders;

use App\Models\Supir;
use Illuminate\Database\Seeder;

class SupirSeeder extends Seeder
{
    public function run(): void
    {
        $supirs = [
            [
                'nama_supir' => 'Dedi Irawan',
                'no_hp' => '081234567801',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8629 FQ',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Sandi Agung',
                'no_hp' => '081234567802',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8258 XA',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Heru',
                'no_hp' => '081234567803',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8395 XI',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Pujianto',
                'no_hp' => '081234567804',
                'alamat' => ' - ',
                'nomor_polisi' => 'BM 9661 RO',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Miswanto',
                'no_hp' => '081234567805',
                'alamat' => ' - ',
                'nomor_polisi' => 'BM 8464 MU',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Aznan',
                'no_hp' => '081234567806',
                'alamat' => ' - ',
                'nomor_polisi' => 'BM 9020 MU',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Budiman',
                'no_hp' => '081234567807',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8607 VD',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'M Yasin',
                'no_hp' => '081234567808',
                'alamat' => ' - ',
                'nomor_polisi' => 'BM 9141 YX',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Mariono',
                'no_hp' => '081234567809',
                'alamat' => ' - ',
                'nomor_polisi' => 'BM 9178 YX',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Zulkifli',
                'no_hp' => '081234567810',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8201 XO',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Dedi Ari',
                'no_hp' => '081234567811',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8370 GZ',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Legino',
                'no_hp' => '081234567812',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8259 XC',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Zean',
                'no_hp' => '081234567813',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8129 XO',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Eko',
                'no_hp' => '081234567814',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8460 XD',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Arip',
                'no_hp' => '081234567815',
                'alamat' => ' - ',
                'nomor_polisi' => 'BK 8559 XB',
                'status' => 'aktif',
            ],
            [
                'nama_supir' => 'Nico',
                'no_hp' => '081234567816',
                'alamat' => ' - ',
                'nomor_polisi' => 'BM 8212 RO',
                'status' => 'aktif',
            ],
        ];

        foreach ($supirs as $supir) {
            $supir['alamat'] = trim((string) ($supir['alamat'] ?? '')) !== ''
                ? $supir['alamat']
                : '-';

            Supir::updateOrCreate(
                ['nama_supir' => $supir['nama_supir']],
                $supir
            );
        }
    }
}
