<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\HasilSaw;
use Illuminate\Support\Facades\Auth;

class HasilController extends Controller
{
    public function index()
    {
        $masyarakat = Auth::user()->masyarakat;

        $hasil = HasilSaw::where('masyarakat_id', $masyarakat?->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('masyarakat.hasil', compact('hasil', 'masyarakat'));
    }
}
