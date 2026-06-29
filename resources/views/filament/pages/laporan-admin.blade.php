<div class="space-y-4">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">{{ $this->getTitle() ?? 'Laporan Admin' }}</h1>
            <p class="text-sm text-gray-500">Cetak laporan PDF berdasarkan periode / tanggal range.</p>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
            <div>
                <label class="text-sm font-medium">Tanggal Mulai</label>
                <input type="date" wire:model="state.tanggal_mulai" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-800 dark:text-gray-100" />
            </div>
            <div>
                <label class="text-sm font-medium">Tanggal Sampai</label>
                <input type="date" wire:model="state.tanggal_sampai" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-800 dark:text-gray-100" />
            </div>
            <div>
                <label class="text-sm font-medium">Periode (untuk SAW)</label>
                <input type="month" wire:model="state.periode" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-800 dark:text-gray-100" />
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-2">
            @php
                $items = [
                    ['key'=>'distribusi', 'label'=>'Distribusi Bantuan'],
                    ['key'=>'penerima_bantuan', 'label'=>'Penerima Bantuan'],
                    ['key'=>'penilaian', 'label'=>'Penilaian Survey'],
                    ['key'=>'hasil_saw', 'label'=>'Hasil Ranking SAW'],
                    ['key'=>'user', 'label'=>'Manajemen User'],
                    ['key'=>'masyarakat', 'label'=>'Data Masyarakat'],
                ];
            @endphp

            @foreach($items as $item)
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-800">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold">{{ $item['label'] }}</div>
                            <div class="mt-1 text-xs text-gray-500">Berdasarkan filter di atas</div>
                        </div>
                        <a class="inline-flex items-center rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-500"
                           href="{{ url('admin/laporan/pdf/'.$item['key']) }}?tanggal_mulai='+encodeURIComponent(@js($this->state['tanggal_mulai'] ?? ''))+'&tanggal_sampai='+encodeURIComponent(@js($this->state['tanggal_sampai'] ?? ''))+'&periode='+encodeURIComponent(@js($this->state['periode'] ?? ''))">
                            Cetak PDF
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

