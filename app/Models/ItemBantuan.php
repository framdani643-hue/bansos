<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemBantuan extends Model
{
    protected $table = 'item_bantuan';
    protected $fillable = ['nama_item', 'satuan', 'keterangan'];

    public function bantuans()
    {
        return $this->belongsToMany(Bantuan::class, 'bantuan_item')
                    ->withPivot('jumlah')->withTimestamps();
    }

    // Alias for backward compatibility
    public function bantuan()
    {
        return $this->bantuans();
    }
}
