<?php

namespace App\Notifications;

use App\Models\Distribusi;
use Illuminate\Notifications\Notification;

class DistribusiBantuanNotification extends Notification
{
    public function __construct(public Distribusi $distribusi)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $penerima = $this->distribusi->penerimaBantuan?->hasilSaw?->masyarakat;
        $bantuan = $this->distribusi->penerimaBantuan?->bantuan;

        return [
            'title' => 'Bantuan Anda telah disalurkan',
            'message' => 'Halo ' . ($penerima?->nama_lengkap ?? 'Anda') . ', bantuan ' . ($bantuan?->nama_bantuan ?? 'yang terdaftar') . ' sudah didistribusikan pada ' . optional($this->distribusi->tanggal_distribusi)->format('d M Y') . '.',
            'distribusi_id' => $this->distribusi->id,
            'penerima_bantuan_id' => $this->distribusi->penerima_bantuan_id,
            'tanggal_distribusi' => $this->distribusi->tanggal_distribusi,
            'bukti_foto' => $this->distribusi->bukti_foto,
            'status' => 'disalurkan',
        ];
    }
}
