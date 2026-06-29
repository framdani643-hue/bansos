<?php

namespace App\Observers;

use App\Models\Masyarakat;
use App\Models\HasilSaw;
use Illuminate\Support\Facades\Log;

class MasyarakatObserver
{
    /**
     * Handle the Masyarakat "created" event.
     *
     * @param  \App\Models\Masyarakat  $masyarakat
     * @return void
     */
    public function created(Masyarakat $masyarakat)
    {
        // Jika ada masyarakat baru, hasil ranking periode ini menjadi tidak valid.
        $this->invalidateCurrentPeriodResults('dibuat');
    }

    /**
     * Handle the Masyarakat "updated" event.
     *
     * @param  \App\Models\Masyarakat  $masyarakat
     * @return void
     */
    public function updated(Masyarakat $masyarakat)
    {
        // Jika data masyarakat diupdate, hasil ranking periode ini juga tidak valid.
        $this->invalidateCurrentPeriodResults('diupdate');
    }

    /**
     * Handle the Masyarakat "deleted" event.
     *
     * @param  \App\Models\Masyarakat  $masyarakat
     * @return void
     */
    public function deleted(Masyarakat $masyarakat)
    {
        // Hapus hasil SAW yang terkait langsung dengan masyarakat yang dihapus.
        $masyarakat->hasilSaw()->delete();

        // Hasil ranking periode ini juga menjadi tidak valid.
        $this->invalidateCurrentPeriodResults('dihapus');
    }

    /**
     * Invalidate (delete) SAW results for the current period.
     *
     * @param string $action
     * @return void
     */
    protected function invalidateCurrentPeriodResults(string $action)
    {
        // Asumsi periode adalah tahun saat ini. Sesuaikan jika Anda menggunakan sistem periode yang berbeda.
        $currentPeriod = date('Y');

        $deletedRows = HasilSaw::where('periode', $currentPeriod)->delete();

        if ($deletedRows > 0) {
            Log::info("Hasil SAW untuk periode {$currentPeriod} telah dihapus karena data masyarakat {$action}. Perhitungan ulang diperlukan.");
        }
    }
}
