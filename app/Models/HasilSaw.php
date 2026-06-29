<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSaw extends Model
{
    protected $table = 'hasil_saw';
    protected $fillable = ['masyarakat_id', 'nilai_akhir', 'ranking', 'status_layak', 'periode'];

    public function masyarakat() { return $this->belongsTo(Masyarakat::class); }
    public function penerimaBantuan() { return $this->hasMany(PenerimaBantuan::class); }
}
