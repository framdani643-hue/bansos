<?php

namespace Database\Seeders;

use App\Models\DetailPenilaian;
use App\Models\Kriteria;
use App\Models\Masyarakat;
use App\Models\Penilaian;
use App\Models\User;
use App\Services\SawService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleMasyarakatSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = User::updateOrCreate(
            ['email' => 'petugas@example.com'],
            [
                'name' => 'Petugas Sampel',
                'username' => 'petugas-sample',
                'password' => Hash::make('password123'),
                'role' => 'petugas',
                'status' => 'aktif',
            ]
        );

        $kriteriaByCode = Kriteria::pluck('id', 'kode');

        $samples = [
            [
                'email' => 'layak1@example.com',
                'username' => 'layak1',
                'name' => 'Masyarakat Layak 1',
                'nik' => '3201010101010001',
                'nilai' => ['C1' => 5, 'C2' => 5, 'C3' => 4, 'C4' => 5],
            ],
            [
                'email' => 'layak2@example.com',
                'username' => 'layak2',
                'name' => 'Masyarakat Layak 2',
                'nik' => '3201010101010002',
                'nilai' => ['C1' => 4, 'C2' => 4, 'C3' => 3, 'C4' => 4],
            ],
            [
                'email' => 'cukup@example.com',
                'username' => 'cukup',
                'name' => 'Masyarakat Cukup',
                'nik' => '3201010101010003',
                'nilai' => ['C1' => 3, 'C2' => 3, 'C3' => 2, 'C4' => 3],
            ],
            [
                'email' => 'tidaklayak1@example.com',
                'username' => 'tidaklayak1',
                'name' => 'Masyarakat Tidak Layak 1',
                'nik' => '3201010101010004',
                'nilai' => ['C1' => 2, 'C2' => 2, 'C3' => 2, 'C4' => 2],
            ],
            [
                'email' => 'tidaklayak2@example.com',
                'username' => 'tidaklayak2',
                'name' => 'Masyarakat Tidak Layak 2',
                'nik' => '3201010101010005',
                'nilai' => ['C1' => 1, 'C2' => 1, 'C3' => 1, 'C4' => 1],
            ],
            [
                'email' => 'tidaklayak3@example.com',
                'username' => 'tidaklayak3',
                'name' => 'Masyarakat Tidak Layak 3',
                'nik' => '3201010101010006',
                'nilai' => ['C1' => 2, 'C2' => 1, 'C3' => 1, 'C4' => 1],
            ],
        ];

        foreach ($samples as $sample) {
            $user = User::updateOrCreate(
                ['email' => $sample['email']],
                [
                    'name' => $sample['name'],
                    'username' => $sample['username'],
                    'password' => Hash::make('password123'),
                    'role' => 'masyarakat',
                    'status' => 'aktif',
                ]
            );

            $masyarakat = Masyarakat::updateOrCreate(
                ['nik' => $sample['nik']],
                [
                    'user_id' => $user->id,
                    'nama_lengkap' => $sample['name'],
                    'tempat_lahir' => 'Bandung',
                    'tanggal_lahir' => '1990-01-01',
                    'jenis_kelamin' => 'L',
                    'alamat' => 'Jl. Contoh No. ' . $sample['username'],
                    'rt' => '001',
                    'rw' => '002',
                    'kelurahan' => 'Sukapura',
                    'kecamatan' => 'Cimahi',
                    'no_hp' => '0812' . rand(10000000, 99999999),
                    'status_pernikahan' => 'kawin',
                    'profesi' => 'Wiraswasta',
                    'pendapatan' => 2000000,
                    'jumlah_tanggungan' => 3,
                    'status_rumah' => 'milik_sendiri',
                    'foto_ktp' => 'ktp/sample.jpg',
                ]
            );

            $penilaian = Penilaian::updateOrCreate(
                ['masyarakat_id' => $masyarakat->id, 'petugas_id' => $petugas->id],
                [
                    'tanggal_survey' => now()->toDateString(),
                    'catatan' => 'Data sampel untuk uji SAW',
                    'status' => 'selesai',
                ]
            );

            $penilaian->detail()->delete();
            foreach ($sample['nilai'] as $kode => $nilai) {
                if (!isset($kriteriaByCode[$kode])) {
                    continue;
                }

                DetailPenilaian::create([
                    'penilaian_id' => $penilaian->id,
                    'kriteria_id' => $kriteriaByCode[$kode],
                    'nilai' => (int) $nilai,
                ]);
            }
        }

        app(SawService::class)->hitung(now()->format('Y-m'));
    }
}
