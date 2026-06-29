<?php

namespace Tests\Feature;

use App\Models\Bantuan;
use App\Models\HasilSaw;
use App\Models\Masyarakat;
use App\Models\PenerimaBantuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenerimaBantuanNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_disetujui_penerima_mendapat_notifikasi(): void
    {
        $user = User::create([
            'name' => 'Budi Santoso',
            'username' => 'budi',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 'masyarakat',
            'status' => 'aktif',
        ]);

        $masyarakat = Masyarakat::create([
            'user_id' => $user->id,
            'nik' => '3201010101010001',
            'nama_lengkap' => 'Budi Santoso',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Contoh No.1',
            'rt' => '001',
            'rw' => '002',
            'kelurahan' => 'Sukajaya',
            'kecamatan' => 'Cimahi',
            'no_hp' => '081234567890',
            'status_pernikahan' => 'kawin',
            'profesi' => 'Wiraswasta',
            'pendapatan' => 2000000,
            'jumlah_tanggungan' => 3,
            'status_rumah' => 'milik_sendiri',
        ]);

        $hasilSaw = HasilSaw::create([
            'masyarakat_id' => $masyarakat->id,
            'nilai_akhir' => 0.95,
            'ranking' => 1,
            'status_layak' => true,
            'periode' => '2026-06',
        ]);

        $bantuan = Bantuan::create([
            'nama_bantuan' => 'Bantuan Pangan',
            'periode' => '2026-06',
            'kuota' => 10,
            'keterangan' => 'Paket sembako',
        ]);

        PenerimaBantuan::create([
            'hasil_saw_id' => $hasilSaw->id,
            'bantuan_id' => $bantuan->id,
            'tanggal_tetap' => now()->toDateString(),
            'status' => 'disetujui',
        ]);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $user->id,
            'notifiable_type' => User::class,
        ]);
    }
}
