<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilSaw;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SawService
{
    /**
     * Menghitung dan menyimpan peringkat SAW untuk periode tertentu.
     *
     * @param string $periode Format 'YYYY-MM', contoh: '2024-07'
     * @return void
     */
    public function hitung(string $periode): void
    {
        Log::info("Memulai perhitungan SAW untuk periode: {$periode}");

        try {
            $parsedPeriod = Carbon::createFromFormat('Y-m', $periode)->startOfMonth();
        } catch (\Exception $e) {
            Log::error("Format periode tidak valid: {$periode}. Diharapkan format 'YYYY-MM'.", ['exception' => $e]);
            return;
        }

        // 1. Ambil semua kriteria dan penilaian yang relevan.
        // Hanya ambil penilaian 'selesai' dalam bulan dan tahun dari periode yang diberikan.
        $kriteria = Kriteria::all();
        $penilaian = Penilaian::with(['detail', 'masyarakat'])
            ->where('status', 'selesai')
            ->whereYear('tanggal_survey', $parsedPeriod->year)
            ->whereMonth('tanggal_survey', $parsedPeriod->month)
            ->get();

        if ($penilaian->isEmpty()) {
            Log::warning("Tidak ada data penilaian 'selesai' yang ditemukan untuk periode {$periode}. Perhitungan dibatalkan.");
            // Hapus hasil lama jika ada, untuk konsistensi
            HasilSaw::where('periode', $periode)->delete();
            return;
        }

        // 2. Bangun matriks keputusan [masyarakat_id => [kriteria_id => nilai]].
        // Ini mengubah data dari format relasional ke format matriks untuk perhitungan.
        $matriks = [];
        foreach ($penilaian as $p) {
            // Pastikan masyarakat dan detailnya ada
            if (!$p->masyarakat || $p->detail->isEmpty()) {
                continue;
            }
            foreach ($p->detail as $d) {
                $matriks[$p->masyarakat_id][$d->kriteria_id] = (float) $d->nilai;
            }
        }

        if (empty($matriks)) {
            Log::warning("Matriks keputusan kosong meskipun ada data penilaian. Cek relasi 'detail_penilaian'. Periode: {$periode}");
            return;
        }

        // 3. Normalisasi matriks menggunakan metode Min-Max.
        $normalisasi = [];
        foreach ($kriteria as $k) {
            $nilaiKolom = collect($matriks)->pluck($k->id)->filter(fn ($val) => !is_null($val));

            if ($nilaiKolom->isEmpty()) {
                Log::warning("Tidak ada nilai untuk kriteria '{$k->nama_kriteria}' (ID: {$k->id}) pada periode {$periode}.");
                continue;
            }

            $max = $nilaiKolom->max();
            $min = $nilaiKolom->min();
            $range = $max - $min;

            foreach ($matriks as $mid => $row) {
                $val = (float) ($row[$k->id] ?? 0);

                if ($range > 0) {
                    if ($k->atribut === 'cost') {
                        $normalisasi[$mid][$k->id] = ($max - $val) / $range;
                    } else {
                        $normalisasi[$mid][$k->id] = ($val - $min) / $range;
                    }
                } else {
                    $normalisasi[$mid][$k->id] = 1;
                }
            }
        }

        // 4. Hitung nilai preferensi (nilai akhir) dengan mengalikan matriks ternormalisasi dengan bobot kriteria.
        $hasil = [];
        foreach ($normalisasi as $mid => $row) {
            $nilaiAkhir = 0;
            foreach ($kriteria as $k) {
                if (isset($row[$k->id])) {
                    $nilaiAkhir += $row[$k->id] * ($k->bobot / 100);
                }
            }
            $hasil[$mid] = $nilaiAkhir;
        }

        // 5. Urutkan hasil dari yang tertinggi ke terendah untuk menentukan ranking.
        arsort($hasil);

        // 6. Simpan hasil ke database dalam satu transaksi.
        DB::transaction(function () use ($hasil, $periode) {
            // Hapus hasil lama untuk periode ini sebelum memasukkan yang baru.
            HasilSaw::where('periode', $periode)->delete();

            $ranking = 1;
            foreach ($hasil as $mid => $nilai) {
                HasilSaw::create([
                    'masyarakat_id' => $mid,
                    'nilai_akhir'   => round($nilai, 4),
                    'ranking'       => $ranking++,
                    // Status 'Layak' jika nilai akhir >= 0.5 (ambang batas)
                    'status_layak'  => $nilai >= 0.5,
                    'periode'       => $periode,
                ]);
            }
        });

        Log::info("Perhitungan SAW untuk periode {$periode} selesai. " . count($hasil) . " hasil disimpan.");
    }
}
