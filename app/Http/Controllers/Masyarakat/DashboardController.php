<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Distribusi;
use App\Models\PenerimaBantuan;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $masyarakat = $user?->masyarakat;

        $hasilSaw = $masyarakat
            ? $masyarakat->hasilSaw()->latest('created_at')->first()
            : null;

        $distribusi = $masyarakat
            ? Distribusi::whereHas('penerimaBantuan.hasilSaw', function ($q) use ($masyarakat) {
                $q->where('masyarakat_id', $masyarakat->id);
            })->count()
            : 0;

        $penerimaBantuanAktif = $masyarakat
            ? PenerimaBantuan::where('status', 'disetujui')
                ->whereNotNull('verifikasi_token')
                ->whereHas('hasilSaw', function ($q) use ($masyarakat) {
                    $q->where('masyarakat_id', $masyarakat->id);
                })
                ->with('bantuan')
                ->latest('created_at')
                ->first()
            : null;

        $qrCodeSvg = $penerimaBantuanAktif?->verifikasi_token
            ? QrCode::size(200)->generate($penerimaBantuanAktif->verifikasi_token)
            : null;

        $notifications = collect();

        if ($user) {
            $notifications = $user->notifications()->latest()->take(5)->get();
            $user->unreadNotifications()->update(['read_at' => now()]);
        }

        return view('masyarakat.dashboard', compact('user', 'masyarakat', 'hasilSaw', 'distribusi', 'notifications', 'penerimaBantuanAktif', 'qrCodeSvg'));
    }
}
