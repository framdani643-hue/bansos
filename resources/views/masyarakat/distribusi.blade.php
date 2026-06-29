@extends('layouts.masyarakat')
@section('title', 'Riwayat Bantuan')

@section('content')
<div class="mb-8">
    <h1 class="font-display text-3xl text-[var(--grain-900)] mb-2">Riwayat Bantuan</h1>
    <p class="text-[var(--grain-600)]">Daftar bantuan pangan yang telah diterima.</p>
</div>

@if($distribusi->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] p-12 text-center">
        <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background:var(--grain-100)">
            <svg class="w-8 h-8" style="color:var(--grain-400)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m0-10l8 4"/></svg>
        </div>
        <p class="text-lg font-medium text-[var(--grain-800)] mb-1">Belum Ada Riwayat</p>
        <p class="text-sm text-[var(--grain-600)]">Anda belum pernah menerima bantuan pangan.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($distribusi as $d)
        <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-5">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2.5 py-1 rounded-md text-xs font-semibold" style="background:var(--leaf-100); color:var(--leaf-600)">{{ $d->penerimaBantuan->bantuan->nama_bantuan }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-x-6 gap-y-2 text-sm">
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)]">Periode</p>
                                <p class="font-medium text-[var(--ink)]">{{ $d->penerimaBantuan->bantuan->periode }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)]">Tanggal Terima</p>
                                <p class="font-medium text-[var(--ink)]">{{ \Carbon\Carbon::parse($d->tanggal_distribusi)->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg" style="background:var(--leaf-100)">
                        <svg class="w-4 h-4" style="color:var(--leaf-600)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-xs font-semibold" style="color:var(--leaf-600)">Disampaikan</span>
                    </div>
                </div>

                @if($d->penerimaBantuan->bantuan->items->isNotEmpty())
                <div class="mt-4 pt-4 border-t border-[var(--grain-200)]">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[var(--grain-600)] mb-3">Isi Paket Bantuan</p>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                        @foreach($d->penerimaBantuan->bantuan->items as $item)
                        <div class="flex items-center gap-2 px-3 py-2 rounded-lg" style="background:var(--grain-50)">
                            <svg class="w-4 h-4 shrink-0" style="color:var(--grain-600)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4"/></svg>
                            <div>
                                <p class="text-xs font-medium text-[var(--grain-800)]">{{ $item->nama_item }}</p>
                                <p class="text-xs text-[var(--grain-600)]">{{ $item->pivot->jumlah }} {{ $item->satuan }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($d->catatan)
                <div class="mt-3 flex items-start gap-2 text-xs text-[var(--grain-600)]">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    <span>{{ $d->catatan }}</span>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection