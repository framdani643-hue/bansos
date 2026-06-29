<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kriteria;
use App\Models\SubKriteria;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode' => 'C1', 'nama_kriteria' => 'Pendapatan',
                'atribut' => 'cost', 'bobot' => 40,
                'sub' => [
                    ['label' => '< Rp 500.000', 'nilai' => 1],
                    ['label' => 'Rp 500.000 - Rp 1.000.000', 'nilai' => 2],
                    ['label' => 'Rp 1.000.000 - Rp 2.000.000', 'nilai' => 3],
                    ['label' => 'Rp 2.000.000 - Rp 3.000.000', 'nilai' => 4],
                    ['label' => '> Rp 3.000.000', 'nilai' => 5],
                ],
            ],
            [
                'kode' => 'C2', 'nama_kriteria' => 'Jumlah Tanggungan',
                'atribut' => 'benefit', 'bobot' => 30,
                'sub' => [
                    ['label' => '> 4 orang', 'nilai' => 5],
                    ['label' => '1 orang', 'nilai' => 1],
                    ['label' => '2 orang', 'nilai' => 2],
                    ['label' => '3 orang', 'nilai' => 3],
                    ['label' => '4 orang', 'nilai' => 4],

                ],
            ],
            [
                'kode' => 'C3', 'nama_kriteria' => 'Status Rumah',
                'atribut' => 'cost', 'bobot' => 20,
                'sub' => [
                    ['label' => 'Menumpang', 'nilai' => 1],
                    ['label' => 'Sewa', 'nilai' => 2],
                    ['label' => 'Rumah Dinas', 'nilai' => 3],
                    ['label' => 'Milik Sendiri', 'nilai' => 4],
                    ['label' => 'Rumah Dinas + Aset', 'nilai' => 5],
                ],
            ],
            [
                'kode' => 'C4', 'nama_kriteria' => 'Profesi',
                'atribut' => 'cost', 'bobot' => 10,
                'sub' => [
                    ['label' => 'Tidak Bekerja', 'nilai' => 1],
                    ['label' => 'Buruh/Petani', 'nilai' => 2],
                    ['label' => 'Pedagang Kecil', 'nilai' => 3],
                    ['label' => 'Wiraswasta', 'nilai' => 4],
                    ['label' => 'PNS/Karyawan', 'nilai' => 5],
                ],
            ],
        ];

        foreach ($data as $item) {
            $kriteria = Kriteria::updateOrCreate(
                ['kode' => $item['kode']],
                [
                    'nama_kriteria' => $item['nama_kriteria'],
                    'atribut'       => $item['atribut'],
                    'bobot'         => $item['bobot'],
                ]
            );
            foreach ($item['sub'] as $sub) {
                SubKriteria::updateOrCreate(
                    ['kriteria_id' => $kriteria->id, 'label' => $sub['label']],
                    ['nilai' => $sub['nilai']]
                );
            }
        }
    }
}
