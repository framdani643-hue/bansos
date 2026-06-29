<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekStatusAktif
{
    public function handle(Request $request, Closure $next)
    {
        // Skip middleware untuk route filament & livewire
        if ($request->is('admin*') || $request->is('livewire*')) {
            return $next($request);
        }

        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role === 'masyarakat' && $user->status !== 'aktif') {
                Auth::logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun Anda belum diverifikasi oleh admin.']);
            }
        }

        return $next($request);
    }
}
