<?php

namespace Tests\Feature;

use App\Models\Masyarakat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_receives_notification_when_new_masyarakat_registers(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $response = $this->post('/daftar', [
            'nik' => '3201010101010002',
            'nama_lengkap' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1992-02-02',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Contoh No.2',
            'rt' => '001',
            'rw' => '002',
            'kelurahan' => 'Sukajaya',
            'kecamatan' => 'Cimahi',
            'no_hp' => '081234567891',
            'status_pernikahan' => 'belum_kawin',
            'profesi' => 'Ibu Rumah Tangga',
            'pendapatan' => 1500000,
            'jumlah_tanggungan' => 2,
            'status_rumah' => 'sewa',
            'foto_ktp' =>
                $this->createUploadedFile('foto_ktp', 'image/jpeg', 'ktp.jpg'),
        ]);

        $response->assertRedirect(route('login'));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $admin->id,
            'notifiable_type' => User::class,
        ]);
    }

    private function createUploadedFile(string $fieldName, string $mimeType, string $fileName): \Illuminate\Http\UploadedFile
    {
        $tempFile = tempnam(sys_get_temp_dir(), $fieldName);
        file_put_contents($tempFile, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAACklEQVR4nGMAAIAAeIhYAAAAAElFTkSuQmCC'));

        return new \Illuminate\Http\UploadedFile($tempFile, $fileName, $mimeType, null, true);
    }
}
