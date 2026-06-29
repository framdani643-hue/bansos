@extends('layouts.masyarakat')
@section('title', 'Profil')

@section('content')
<div class="mb-8">
    <h1 class="font-display text-3xl text-[var(--grain-900)] mb-2">Pengaturan Profil</h1>
    <p class="text-[var(--grain-600)]">Kelola data diri dan kata sandi Anda.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Form Profil --}}
    <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] overflow-hidden">
        <div class="px-6 py-4 border-b border-[var(--grain-200)]">
            <h2 class="font-display text-lg text-[var(--grain-900)]">Data Diri</h2>
        </div>
        <form method="POST" action="{{ route('masyarakat.profil.update') }}" enctype="multipart/form-data" class="p-6">
            @csrf @method('PUT')

            <div class="space-y-4">
                @php $fields = [
                    ['nama_lengkap', 'Nama Lengkap', 'text'],
                    ['no_hp', 'No HP', 'tel'],
                    ['profesi', 'Profesi', 'text'],
                    ['pendapatan', 'Pendapatan (Rp)', 'number'],
                    ['jumlah_tanggungan', 'Jumlah Tanggungan', 'number'],
                    ['rt', 'RT', 'text'],
                    ['rw', 'RW', 'text'],
                    ['kelurahan', 'Kelurahan', 'text'],
                    ['kecamatan', 'Kecamatan', 'text'],
                ]; @endphp

                @foreach($fields as [$name, $label, $type])
                <div>
                    <label class="block text-sm font-medium text-[var(--grain-800)] mb-1.5">{{ $label }}</label>
                    <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $masyarakat?->$name) }}"
                        class="w-full border border-[var(--grain-200)] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[var(--terracotta-500)] focus:ring-1 focus:ring-[var(--terracotta-500)]">
                    @error($name)<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                @endforeach

                <div>
                    <label class="block text-sm font-medium text-[var(--grain-800)] mb-1.5">Alamat</label>
                    <textarea name="alamat" rows="3"
                        class="w-full border border-[var(--grain-200)] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[var(--terracotta-500)] focus:ring-1 focus:ring-[var(--terracotta-500)]">{{ old('alamat', $masyarakat?->alamat) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[var(--grain-800)] mb-1.5">Status Rumah</label>
                    <select name="status_rumah"
                        class="w-full border border-[var(--grain-200)] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[var(--terracotta-500)] focus:ring-1 focus:ring-[var(--terracotta-500)]">
                        @foreach(['milik_sendiri'=>'Milik Sendiri','sewa'=>'Sewa','menumpang'=>'Menumpang','rumah_dinas'=>'Rumah Dinas'] as $val => $label)
                            <option value="{{ $val }}" {{ $masyarakat?->status_rumah === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[var(--grain-800)] mb-1.5">Foto KTP</label>
                    <input type="file" name="foto_ktp" accept="image/*"
                        class="w-full text-sm text-[var(--grain-600)] file:mr-3 file:px-3 file:py-1.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:[var(--terracotta-500)] file:bg-[var(--terracotta-50)] hover:file:bg-[var(--terracotta-100)]">
                </div>
            </div>

            <button type="submit"
                class="w-full mt-6 bg-[var(--terracotta-500)] hover:bg-[var(--terracotta-600)] text-white py-2.5 rounded-lg text-sm font-semibold transition-colors">
                Simpan Perubahan
            </button>
        </form>
    </div>

    {{-- Form Password --}}
    <div class="bg-white rounded-2xl shadow-sm border border-[var(--grain-200)] overflow-hidden">
        <div class="px-6 py-4 border-b border-[var(--grain-200)]">
            <h2 class="font-display text-lg text-[var(--grain-900)]">Ubah Kata Sandi</h2>
        </div>
        <form method="POST" action="{{ route('masyarakat.profil.password') }}" class="p-6">
            @csrf @method('PUT')

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-[var(--grain-800)] mb-1.5">Kata Sandi Lama</label>
                    <input type="password" name="current_password"
                        class="w-full border border-[var(--grain-200)] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[var(--terracotta-500)] focus:ring-1 focus:ring-[var(--terracotta-500)]">
                    @error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[var(--grain-800)] mb-1.5">Kata Sandi Baru</label>
                    <input type="password" name="password"
                        class="w-full border border-[var(--grain-200)] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[var(--terracotta-500)] focus:ring-1 focus:ring-[var(--terracotta-500)]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-[var(--grain-800)] mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation"
                        class="w-full border border-[var(--grain-200)] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[var(--terracotta-500)] focus:ring-1 focus:ring-[var(--terracotta-500)]">
                </div>
            </div>

            <button type="submit"
                class="w-full mt-6 bg-[var(--grain-700)] hover:bg-[var(--grain-800)] text-white py-2.5 rounded-lg text-sm font-semibold transition-colors">
                Ubah Kata Sandi
            </button>
        </form>
    </div>

</div>
@endsection