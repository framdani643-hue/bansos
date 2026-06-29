<?php

namespace App\Models;

use App\Services\SawService;
use Illuminate\Database\Eloquent\Model;

class Masyarakat extends Model
{
    protected $table = 'masyarakat';

    protected $fillable = [
        'user_id', 'nik', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'alamat', 'rt', 'rw', 'kelurahan', 'kecamatan',
        'no_hp', 'status_pernikahan', 'profesi', 'pendapatan',
        'jumlah_tanggungan', 'status_rumah', 'foto_ktp',
    ];

    protected static function booted(): void
    {
        static::saved(function (self $masyarakat) {
            app(SawService::class)->hitung(now()->format('Y-m'));
        });

        static::deleted(function (self $masyarakat) {
            app(SawService::class)->hitung(now()->format('Y-m'));
        });
    }

    public function user() { return $this->belongsTo(User::class); }
    public function penilaian() { return $this->hasMany(Penilaian::class); }
    public function hasilSaw() { return $this->hasMany(HasilSaw::class); }
}
