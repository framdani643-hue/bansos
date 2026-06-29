<?php

namespace App\Notifications;

use App\Models\Masyarakat;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMasyarakatRegistrationNotification extends Notification
{
    use Queueable;

    public function __construct(public User $user, public Masyarakat $masyarakat)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Pendaftaran masyarakat baru',
            'message' => $this->user->name . ' mendaftar sebagai masyarakat dan menunggu persetujuan Anda.',
            'user_id' => $this->user->id,
            'masyarakat_id' => $this->masyarakat->id,
            'type' => 'registration_pending',
        ];
    }
}
