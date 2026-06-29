<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectByRole
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Masyarakat yang belum aktif → logout
            if ($user->role === 'masyarakat' && $user->status !== 'aktif') {
                Auth::logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun Anda sedang ditinjau admin. Silakan tunggu 1x24 jam untuk verifikasi.']);
            }

            // Admin/petugas jangan masuk route masyarakat
            if (in_array($user->role, ['admin', 'petugas']) && $request->is('dashboard*')) {
                return redirect('/admin');
            }

            // Masyarakat jangan masuk /admin
            if ($user->role === 'masyarakat' && $request->is('admin*')) {
                return redirect()->route('masyarakat.dashboard');
            }
        }

        return $next($request);
    }
}
