<?php

namespace App\Notifications;

use App\Models\PenerimaBantuan;
use Illuminate\Notifications\Notification;

class PenerimaBantuanApprovedNotification extends Notification
{
    public function __construct(public PenerimaBantuan $penerima)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $bantuan = $this->penerima->bantuan;
        $masyarakat = $this->penerima->hasilSaw?->masyarakat;

        return [
            'title' => 'Anda terpilih sebagai penerima bantuan',
            'message' => 'Selamat, ' . ($masyarakat?->nama_lengkap ?? 'Anda') . ' telah ditetapkan sebagai penerima ' . ($bantuan?->nama_bantuan ?? 'bantuan') . '. Kode verifikasi sudah tersedia di dashboard Anda.',
            'penerima_bantuan_id' => $this->penerima->id,
            'status' => $this->penerima->status,
            'verifikasi_token' => $this->penerima->verifikasi_token,
        ];
    }
}
