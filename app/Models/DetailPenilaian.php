<?php

namespace App\Models;

use App\Services\SawService;
use Illuminate\Database\Eloquent\Model;

class DetailPenilaian extends Model
{
    protected $table = 'detail_penilaian';
    protected $fillable = ['penilaian_id', 'kriteria_id', 'nilai'];

    protected static function booted(): void
    {
        static::saved(function (self $detail) {
            app(SawService::class)->hitung(now()->format('Y-m'));
        });

        static::deleted(function (self $detail) {
            app(SawService::class)->hitung(now()->format('Y-m'));
        });
    }

    public function penilaian() { return $this->belongsTo(Penilaian::class, 'penilaian_id'); }
    public function kriteria() { return $this->belongsTo(Kriteria::class); }
}
