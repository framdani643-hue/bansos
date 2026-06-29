<?php

namespace App\Models;

use App\Services\SawService;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';
    protected $fillable = ['masyarakat_id', 'petugas_id', 'tanggal_survey', 'catatan', 'status'];

    protected static function booted(): void
    {
        static::saved(function (self $penilaian) {
            if ($penilaian->status === 'selesai') {
                app(SawService::class)->hitung(now()->format('Y-m'));
            }
        });

        static::deleted(function (self $penilaian) {
            app(SawService::class)->hitung(now()->format('Y-m'));
        });
    }

    public function masyarakat() { return $this->belongsTo(Masyarakat::class); }
    public function petugas() { return $this->belongsTo(User::class, 'petugas_id'); }
    public function detail() { return $this->hasMany(DetailPenilaian::class, 'penilaian_id'); }
}
