<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
// app/Models/User.php



class User extends Authenticatable implements FilamentUser
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'role', 'status',
    ];

    protected $hidden = ['password', 'remember_token'];
    protected $casts  = ['email_verified_at' => 'datetime'];

    // Hanya admin & petugas yang boleh masuk /admin
    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, ['admin', 'petugas'])
            && $this->status === 'aktif';
    }

    public function masyarakat()
    {
        return $this->hasOne(Masyarakat::class);
    }

    public function unreadNotificationsCount(): int
    {
        return $this->unreadNotifications()->count();
    }
}
