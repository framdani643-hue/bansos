<?php

namespace App\Http\Controllers\Admin;

use App\Models\Distribusi;
use App\Models\PenerimaBantuan;
use App\Models\Penilaian;
use App\Models\HasilSaw;
use App\Models\User;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\PDF;
use App\Http\Controllers\Controller;

class LaporanPdfController extends Controller
{
    public function cetak(Request $request, string $jenis)
    {
        $jenis = Str::lower($jenis);

        $tanggalMulai = $request->string('tanggal_mulai')->toString();
        $tanggalSampai = $request->string('tanggal_sampai')->toString();
        $periode = $request->string('periode')->toString();

        // Base data
        $title = match ($jenis) {
            'distribusi' => 'Laporan Distribusi Bantuan',
            'penerima_bantuan' => 'Laporan Penerima Bantuan',
            'penilaian' => 'Laporan Penilaian Survey',
            'hasil_saw' => 'Laporan Hasil Ranking SAW',
            'user' => 'Laporan Manajemen User',
            'masyarakat' => 'Laporan Data Masyarakat',
            default => 'Laporan',
        };

        $filters = [
            'tanggal_mulai' => $tanggalMulai ?: null,
            'tanggal_sampai' => $tanggalSampai ?: null,
            'periode' => $periode ?: null,
        ];

        $data = [];

        if ($jenis === 'distribusi') {
            $query = Distribusi::query()->with([
                'petugas',
                'penerimaBantuan.hasilSaw.masyarakat',
                'penerimaBantuan.bantuan.items',
            ]);

            if ($tanggalMulai) {
                $query->whereDate('tanggal_distribusi', '>=', $tanggalMulai);
            }
            if ($tanggalSampai) {
                $query->whereDate('tanggal_distribusi', '<=', $tanggalSampai);
            }

            $data['records'] = $query->orderBy('tanggal_distribusi')->get();
        }

        if ($jenis === 'penerima_bantuan') {
            $query = PenerimaBantuan::query()->with(['hasilSaw.masyarakat', 'bantuan', 'hasilSaw']);

            if ($tanggalMulai) {
                $query->whereDate('tanggal_tetap', '>=', $tanggalMulai);
            }
            if ($tanggalSampai) {
                $query->whereDate('tanggal_tetap', '<=', $tanggalSampai);
            }

            $data['records'] = $query->orderBy('tanggal_tetap')->get();
        }

        if ($jenis === 'penilaian') {
            $query = Penilaian::query()->with(['masyarakat', 'petugas']);

            if ($tanggalMulai) {
                $query->whereDate('tanggal_survey', '>=', $tanggalMulai);
            }
            if ($tanggalSampai) {
                $query->whereDate('tanggal_survey', '<=', $tanggalSampai);
            }

            $data['records'] = $query->orderBy('tanggal_survey')->get();
        }

        if ($jenis === 'hasil_saw') {
            $query = HasilSaw::query()->with(['masyarakat']);

            if ($periode) {
                $query->where('periode', $periode);
            }

            // untuk tetap mendukung tanggal range (optional), fallback ke created_at
            if (!$periode) {
                if ($tanggalMulai) {
                    $query->whereDate('created_at', '>=', $tanggalMulai);
                }
                if ($tanggalSampai) {
                    $query->whereDate('created_at', '<=', $tanggalSampai);
                }
            }

            $data['records'] = $query->orderBy('ranking')->get();
        }

        if ($jenis === 'user') {
            $query = User::query();

            if ($tanggalMulai) {
                $query->whereDate('created_at', '>=', $tanggalMulai);
            }
            if ($tanggalSampai) {
                $query->whereDate('created_at', '<=', $tanggalSampai);
            }

            $data['records'] = $query->orderBy('created_at', 'desc')->get();
        }

        if ($jenis === 'masyarakat') {
            $query = Masyarakat::query()->with('user');

            if ($tanggalMulai) {
                $query->whereDate('created_at', '>=', $tanggalMulai);
            }
            if ($tanggalSampai) {
                $query->whereDate('created_at', '<=', $tanggalSampai);
            }

            $data['records'] = $query->orderBy('created_at', 'desc')->get();
        }

        /** @var PDF $pdf */
        $pdf = app('dompdf.wrapper');

        $view = match ($jenis) {
            'distribusi' => 'filament.laporan.pdf.distribusi',
            'penerima_bantuan' => 'filament.laporan.pdf.penerima_bantuan',
            'penilaian' => 'filament.laporan.pdf.penilaian',
            'hasil_saw' => 'filament.laporan.pdf.hasil_saw',
            'user' => 'filament.laporan.pdf.user',
            'masyarakat' => 'filament.laporan.pdf.masyarakat',
            default => 'filament.laporan.pdf.distribusi',
        };

        $fileName = 'laporan-' . $jenis . '-' . now()->format('Ymd_His') . '.pdf';

        $pdf->loadView($view, [
            'title' => $title,
            'filters' => $filters,
            ...$data,
        ]);

        return $pdf->download($fileName);
    }
}

