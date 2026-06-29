@extends('layouts.masyarakat')
@section('title', 'Hasil Kelayakan')

@section('content')
<div class="mb-8">
    <h1 class="font-display text-3xl text-[var(--grain-900)] mb-2">Hasil Penilaian Kelayakan</h1>
    <p class="text-[var(--grain-600)]">Riwayat penilaian kelayakan bantuan pangan dengan metode SAW.</p>
</div>

@if($hasil->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] p-12 text-center">
        <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background:var(--grain-100)">
            <svg class="w-8 h-8" style="color:var(--grain-400)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </div>
        <p class="text-lg font-medium text-[var(--grain-800)] mb-1">Belum Ada Hasil</p>
        <p class="text-sm text-[var(--grain-600)]">Hasil penilaian kelayakan akan muncul setelah admin melakukan evaluasi.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($hasil as $h)
        <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] p-5 hover:shadow-md transition-shadow">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2.5 py-1 rounded-md text-xs font-semibold" style="background:var(--grain-100); color:var(--grain-800)">Periode {{ $h->periode }}</span>
                        <span class="text-xs text-[var(--grain-600)]">{{ \Carbon\Carbon::parse($h->created_at)->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-baseline gap-6">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)]">Nilai SAW</p>
                            <p class="text-2xl font-bold text-[var(--grain-900)]">{{ number_format($h->nilai_akhir, 4) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)]">Ranking</p>
                            <p class="text-lg font-bold text-[var(--grain-800)]">#{{ $h->ranking }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if($h->status_layak)
                    <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl" style="background:var(--leaf-100)">
                        <svg class="w-5 h-5" style="color:var(--leaf-600)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-semibold text-sm" style="color:var(--leaf-600)">Layak</span>
                    </div>
                    @else
                    <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl" style="background:#FEE2E2">
                        <svg class="w-5 h-5" style="color:#EF4444" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-semibold text-sm" style="color:#DC2626">Tidak Layak</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection