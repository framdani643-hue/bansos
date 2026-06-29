<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria'; // ← tambah ini

    protected $fillable = ['kode', 'nama_kriteria', 'atribut', 'bobot'];

    public function subKriteria() { return $this->hasMany(SubKriteria::class); }
    public function detailPenilaian() { return $this->hasMany(DetailPenilaian::class); }
}
