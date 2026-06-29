<?php

namespace App\Models;

use App\Notifications\DistribusiBantuanNotification;
use Illuminate\Database\Eloquent\Model;

class Distribusi extends Model
{
    protected $table = 'distribusi';
    protected $fillable = ['penerima_bantuan_id', 'petugas_id', 'tanggal_distribusi', 'bukti_foto', 'catatan'];

    protected static function booted(): void
    {
        static::created(function (self $distribusi) {
            $distribusi->penerimaBantuan()->update(['status' => 'disalurkan']);

            $user = $distribusi->penerimaBantuan?->hasilSaw?->masyarakat?->user;

            if ($user) {
                $user->notify(new DistribusiBantuanNotification($distribusi));
            }
        });
    }

    public function penerimaBantuan() { return $this->belongsTo(PenerimaBantuan::class); }
    public function petugas() { return $this->belongsTo(User::class, 'petugas_id'); }
}
