@extends('layouts.masyarakat')
@section('title', 'Dashboard')

@section('content')
{{-- Barcode Section --}}
@if ($penerimaBantuanAktif && $penerimaBantuanAktif->verifikasi_token)
    <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] p-6 mb-8">
        <h2 class="font-display text-xl text-[var(--grain-900)] mb-2">Kode Verifikasi Bantuan Anda</h2>
        <p class="text-[var(--grain-600)] mb-4">
            Selamat! Anda telah ditetapkan sebagai penerima bantuan
            <strong>{{ $penerimaBantuanAktif->bantuan->nama_bantuan }}</strong>
            periode <strong>{{ $penerimaBantuanAktif->bantuan->periode }}</strong>.
            Tunjukkan kode QR di bawah ini kepada petugas saat pengambilan bantuan.
        </p>
        <div class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-lg">
            <div class="p-4 bg-white rounded-lg shadow">
                {!! $qrCodeSvg !!}
            </div>
            <p class="mt-4 text-2xl font-bold tracking-widest text-gray-700">
                {{ $penerimaBantuanAktif->verifikasi_token }}
            </p>
            <p class="mt-1 text-sm text-gray-500">Token Verifikasi</p>
        </div>
    </div>
@endif

{{-- Welcome Section --}}
<div class="mb-8">
    <h1 class="font-display text-3xl text-[var(--grain-900)] mb-2">
        Selamat datang, {{ $user->name }} 👋
    </h1>
    <p class="text-[var(--grain-600)]">Pantau status kelayakan dan bantuan pangan Anda di sini.</p>
</div>

{{-- Status Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] p-5">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:#EFF6FF">
                <svg class="w-5 h-5" style="color:#3B82F6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div>
                <p class="text-sm text-[var(--grain-600)]">Status Akun</p>
                <p class="text-xl font-bold capitalize {{ $user->status === 'aktif' ? 'text-green-600' : 'text-amber-600' }}">
                    {{ $user->status === 'aktif' ? 'Aktif' : 'Menunggu' }}
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] p-5">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:var(--leaf-100)">
                <svg class="w-5 h-5" style="color:var(--leaf-600)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-sm text-[var(--grain-600)]">Status Kelayakan</p>
                <p class="text-xl font-bold {{ $hasilSaw?->status_layak ? 'text-green-600' : ($hasilSaw ? 'text-red-500' : 'text-gray-500') }}">
                    {{ $hasilSaw ? ($hasilSaw->status_layak ? 'Layak' : 'Tidak Layak') : 'Belum Dinilai' }}
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] p-5">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:#FEF3C7">
                <svg class="w-5 h-5" style="color:#D97706" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m0-10l8 4"/></svg>
            </div>
            <div>
                <p class="text-sm text-[var(--grain-600)]">Bantuan Diterima</p>
                <p class="text-xl font-bold" style="color:var(--grain-800)">{{ $distribusi }} kali</p>
            </div>
        </div>
    </div>
</div>

@if($notifications->isNotEmpty())
<div class="mb-8 rounded-2xl border border-[var(--grain-200)] bg-white p-5 shadow-sm">
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-lg text-[var(--grain-900)]">Notifikasi terbaru</h2>
            <p class="text-sm text-[var(--grain-600)]">Informasi terbaru terkait status penerimaan bantuan Anda.</p>
        </div>
        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">{{ $notifications->count() }} baru</span>
    </div>

    <div class="mt-4 space-y-3">
        @foreach($notifications as $notification)
            <div class="rounded-xl border border-[var(--grain-200)] bg-[var(--grain-50)] p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-[var(--grain-900)]">{{ $notification->data['title'] ?? 'Notifikasi' }}</p>
                        <p class="mt-1 text-sm text-[var(--grain-600)]">{{ $notification->data['message'] ?? '-' }}</p>
                    </div>
                    <span class="text-xs text-[var(--grain-500)]">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Quick Actions --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('masyarakat.hasil') }}" class="bg-white rounded-xl shadow-sm border border-[var(--grain-200)] p-4 hover:shadow-md transition-shadow group">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background:var(--leaf-100)">
            <svg class="w-5 h-5" style="color:var(--leaf-600)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </div>
        <p class="font-semibold text-sm text-[var(--grain-800)] group-hover:text-[var(--terracotta-500)] transition-colors">Lihat Hasil</p>
        <p class="text-xs text-[var(--grain-600)]">Kelayakan SAW</p>
    </a>

    <a href="{{ route('masyarakat.distribusi') }}" class="bg-white rounded-xl shadow-sm border border-[var(--grain-200)] p-4 hover:shadow-md transition-shadow group">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background:#FEF3C7">
            <svg class="w-5 h-5" style="color:#D97706" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m0-10l8 4"/></svg>
        </div>
        <p class="font-semibold text-sm text-[var(--grain-800)] group-hover:text-[var(--terracotta-500)] transition-colors">Riwayat</p>
        <p class="text-xs text-[var(--grain-600)]">Penerimaan bantuan</p>
    </a>

    <a href="{{ route('masyarakat.profil.edit') }}" class="bg-white rounded-xl shadow-sm border border-[var(--grain-200)] p-4 hover:shadow-md transition-shadow group">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background:#EFF6FF">
            <svg class="w-5 h-5" style="color:#3B82F6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <p class="font-semibold text-sm text-[var(--grain-800)] group-hover:text-[var(--terracotta-500)] transition-colors">Profil</p>
        <p class="text-xs text-[var(--grain-600)]">Ubah data diri</p>
    </a>


</div>

{{-- Personal Info --}}
@if($masyarakat)
<div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] overflow-hidden">
    <div class="px-5 py-4 border-b border-[var(--grain-200)] flex items-center justify-between">
        <h2 class="font-display text-lg text-[var(--grain-900)]">Data Diri</h2>
        <a href="{{ route('masyarakat.profil.edit') }}" class="text-sm font-medium hover:underline" style="color:var(--terracotta-600)">Edit</a>
    </div>
    <div class="p-5">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-y-4 gap-x-6">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">NIK</p>
                <p class="text-sm font-medium text-[var(--ink)]">{{ $masyarakat->nik }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">No. HP</p>
                <p class="text-sm font-medium text-[var(--ink)]">{{ $masyarakat->no_hp }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">Profesi</p>
                <p class="text-sm font-medium text-[var(--ink)]">{{ $masyarakat->profesi }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">Pendapatan</p>
                <p class="text-sm font-medium text-[var(--ink)]">Rp {{ number_format($masyarakat->pendapatan, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">Alamat</p>
                <p class="text-sm font-medium text-[var(--ink)]">{{ $masyarakat->alamat }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">RT/RW</p>
                <p class="text-sm font-medium text-[var(--ink)]">{{ $masyarakat->rt }}/{{ $masyarakat->rw }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">Kelurahan</p>
                <p class="text-sm font-medium text-[var(--ink)]">{{ $masyarakat->kelurahan }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">Kecamatan</p>
                <p class="text-sm font-medium text-[var(--ink)]">{{ $masyarakat->kecamatan }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">Tanggungan</p>
                <p class="text-sm font-medium text-[var(--ink)]">{{ $masyarakat->jumlah_tanggungan }} orang</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[var(--grain-600)] mb-1">Status Rumah</p>
                <p class="text-sm font-medium text-[var(--ink)]">{{ $masyarakat->status_rumah }}</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
