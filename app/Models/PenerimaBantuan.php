<?php

namespace App\Models;

use App\Notifications\PenerimaBantuanApprovedNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PenerimaBantuan extends Model
{
    protected $table = 'penerima_bantuan';
    protected $fillable = ['hasil_saw_id', 'bantuan_id', 'tanggal_tetap', 'status', 'verifikasi_token'];

    protected static function booted(): void
    {
        static::saving(function (self $penerima) {
            if ($penerima->status === 'disetujui' && blank($penerima->verifikasi_token)) {
                $penerima->verifikasi_token = self::generateUniqueToken();
            }
        });

        static::created(function (self $penerima) {
            if ($penerima->status === 'disetujui') {
                $user = $penerima->hasilSaw?->masyarakat?->user;

                if ($user) {
                    $user->notify(new PenerimaBantuanApprovedNotification($penerima));
                }
            }
        });

        static::updated(function (self $penerima) {
            if ($penerima->wasChanged('status') && $penerima->status === 'disetujui') {
                $user = $penerima->hasilSaw?->masyarakat?->user;

                if ($user) {
                    $user->notify(new PenerimaBantuanApprovedNotification($penerima));
                }
            }
        });
    }

    public static function generateUniqueToken(): string
    {
        do {
            $token = 'PB-' . Str::upper(Str::random(10));
        } while (self::where('verifikasi_token', $token)->exists());

        return $token;
    }

    public function hasilSaw() { return $this->belongsTo(HasilSaw::class); }
    public function bantuan() { return $this->belongsTo(Bantuan::class); }
    public function distribusi() { return $this->hasMany(Distribusi::class); }
}
