<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BantuanItem extends Model
{
    protected $table = 'bantuan_item';
    protected $fillable = ['bantuan_id', 'item_bantuan_id', 'jumlah'];

    public function bantuan(): BelongsTo
    {
        return $this->belongsTo(Bantuan::class);
    }

    public function itemBantuan(): BelongsTo
    {
        return $this->belongsTo(ItemBantuan::class, 'item_bantuan_id');
    }
}