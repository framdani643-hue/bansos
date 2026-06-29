<?php

namespace Tests\Unit;

use App\Models\DetailPenilaian;
use App\Models\HasilSaw;
use App\Models\Kriteria;
use App\Models\Masyarakat;
use App\Models\Penilaian;
use App\Models\User;
use App\Services\SawService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SawServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_cost_criteria_are_normalized_in_reverse_for_saw(): void
    {
        $petugas = User::create([
            'name' => 'Petugas',
            'username' => 'petugas',
            'email' => 'petugas@example.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'status' => 'aktif',
        ]);

        $kriteriaPendapatan = Kriteria::create([
            'kode' => 'C1',
            'nama_kriteria' => 'Pendapatan',
            'atribut' => 'cost',
            'bobot' => 60,
        ]);

        $kriteriaTanggungan = Kriteria::create([
            'kode' => 'C2',
            'nama_kriteria' => 'Jumlah Tanggungan',
            'atribut' => 'benefit',
            'bobot' => 40,
        ]);

        $masyarakatBaik = Masyarakat::create([
            'user_id' => $petugas->id,
            'nik' => '3201010101010001',
            'nama_lengkap' => 'A',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. A',
            'rt' => '001',
            'rw' => '002',
            'kelurahan' => 'A',
            'kecamatan' => 'A',
            'no_hp' => '081111111111',
            'status_pernikahan' => 'kawin',
            'profesi' => 'Wiraswasta',
            'pendapatan' => 2000000,
            'jumlah_tanggungan' => 1,
            'status_rumah' => 'sewa',
        ]);

        $masyarakatBuruk = Masyarakat::create([
            'user_id' => $petugas->id,
            'nik' => '3201010101010002',
            'nama_lengkap' => 'B',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1991-01-01',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. B',
            'rt' => '001',
            'rw' => '002',
            'kelurahan' => 'B',
            'kecamatan' => 'B',
            'no_hp' => '082222222222',
            'status_pernikahan' => 'belum_kawin',
            'profesi' => 'Tidak Bekerja',
            'pendapatan' => 5000000,
            'jumlah_tanggungan' => 5,
            'status_rumah' => 'milik_sendiri',
        ]);

        $penilaianBaik = Penilaian::create([
            'masyarakat_id' => $masyarakatBaik->id,
            'petugas_id' => $petugas->id,
            'tanggal_survey' => now()->toDateString(),
            'status' => 'selesai',
        ]);

        $penilaianBuruk = Penilaian::create([
            'masyarakat_id' => $masyarakatBuruk->id,
            'petugas_id' => $petugas->id,
            'tanggal_survey' => now()->toDateString(),
            'status' => 'selesai',
        ]);

        DetailPenilaian::create(['penilaian_id' => $penilaianBaik->id, 'kriteria_id' => $kriteriaPendapatan->id, 'nilai' => 2]);
        DetailPenilaian::create(['penilaian_id' => $penilaianBaik->id, 'kriteria_id' => $kriteriaTanggungan->id, 'nilai' => 1]);

        DetailPenilaian::create(['penilaian_id' => $penilaianBuruk->id, 'kriteria_id' => $kriteriaPendapatan->id, 'nilai' => 4]);
        DetailPenilaian::create(['penilaian_id' => $penilaianBuruk->id, 'kriteria_id' => $kriteriaTanggungan->id, 'nilai' => 5]);

        app(SawService::class)->hitung('2026-06');

        $baik = HasilSaw::where('masyarakat_id', $masyarakatBaik->id)->first();
        $buruk = HasilSaw::where('masyarakat_id', $masyarakatBuruk->id)->first();

        $this->assertNotNull($baik);
        $this->assertNotNull($buruk);
        $this->assertSame(1, $baik->ranking);
        $this->assertSame(2, $buruk->ranking);
    }
}
