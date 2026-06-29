<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bantuan extends Model
{
    protected $table = 'bantuan';
    protected $fillable = ['nama_bantuan', 'periode', 'kuota', 'keterangan'];

    public function items()
    {
        return $this->belongsToMany(ItemBantuan::class, 'bantuan_item')
                    ->withPivot('jumlah')->withTimestamps();
    }

    public function bantuanItems()
    {
        return $this->hasMany(BantuanItem::class);
    }

    public function penerimaBantuan() { return $this->hasMany(PenerimaBantuan::class); }
}
