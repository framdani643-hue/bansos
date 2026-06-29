<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Sistem Bantuan Pangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{
            --grain-50:#FBF8F1; --grain-100:#F3ECDC; --grain-200:#E6D9BC;
            --grain-400:#C9A964; --grain-600:#A67C2E; --grain-800:#6B4E1F; --grain-900:#3D2C12;
            --terracotta-500:#C1623E; --terracotta-600:#A24E2F; --terracotta-700:#7D3B22;
            --leaf-500:#5F7C4C; --leaf-600:#4A6339; --leaf-100:#E4EBDB;
            --ink:#2A2620;
        }
        body{ font-family:'Inter',ui-sans-serif,system-ui,sans-serif; background:var(--grain-50); color:var(--ink); }
        .font-display{ font-family:'Fraunces',Georgia,serif; }
        .step-active{ background:var(--terracotta-500); color:#fff; }
        .step-done{ background:var(--leaf-500); color:#fff; }
        .step-pending{ background:var(--grain-200); color:var(--grain-600); }
        .field-input{
            width:100%; border:1.5px solid var(--grain-200); background:#fff;
            border-radius:10px; padding:11px 14px; font-size:14.5px; color:var(--ink);
            transition:border-color .15s, box-shadow .15s;
        }
        .field-input:focus{ outline:none; border-color:var(--terracotta-500); box-shadow:0 0 0 3px rgba(193,98,62,.12); }
        .field-input.err{ border-color:#C1432F; }
        .field-label{ font-size:13px; font-weight:600; color:var(--grain-800); margin-bottom:6px; display:block; }
        .panel{ display:none; }
        .panel.active{ display:block; animation:fadein .35s ease; }
        @keyframes fadein{ from{opacity:0; transform:translateY(6px)} to{opacity:1; transform:translateY(0)} }
        .upload-zone{
            border:2px dashed var(--grain-200); border-radius:14px; background:var(--grain-100);
            transition:border-color .15s, background .15s; cursor:pointer;
        }
        .upload-zone:hover, .upload-zone.drag{ border-color:var(--terracotta-500); background:#fff; }
        .grain-texture{
            background-image: radial-gradient(circle at 20% 30%, rgba(166,124,46,.10) 0, transparent 45%),
                               radial-gradient(circle at 80% 70%, rgba(95,124,76,.12) 0, transparent 50%);
        }
        .stalk{ animation: sway 6s ease-in-out infinite; transform-origin: bottom center; }
        .stalk:nth-child(2){ animation-delay:-1.5s; }
        .stalk:nth-child(3){ animation-delay:-3s; }
        .stalk:nth-child(4){ animation-delay:-4.5s; }
        @media (prefers-reduced-motion: no-preference){
            @keyframes sway{ 0%,100%{ transform:rotate(-1.5deg);} 50%{ transform:rotate(1.5deg);} }
        }
        @media (prefers-reduced-motion: reduce){ .stalk{ animation:none; } }
        .success-overlay{ position:fixed; inset:0; z-index:50; display:none; align-items:center; justify-content:center; background:rgba(61,44,18,.55); backdrop-filter:blur(2px); }
        .success-overlay.show{ display:flex; }
        .success-card{ animation: popin .4s cubic-bezier(.34,1.56,.64,1); }
        @keyframes popin{ from{opacity:0; transform:scale(.92) translateY(10px);} to{opacity:1; transform:scale(1) translateY(0);} }
        .seal-ring{ animation: ringgrow .6s ease-out .15s both; }
        @keyframes ringgrow{ from{ stroke-dashoffset:163; } to{ stroke-dashoffset:0; } }
        .seal-check{ animation: checkdraw .35s ease-out .55s both; }
        @keyframes checkdraw{ from{ stroke-dashoffset:24; } to{ stroke-dashoffset:0; } }
    </style>
</head>
<body class="min-h-screen grain-texture">

<div class="min-h-screen flex">

    {{-- LEFT — Illustration / brand panel --}}
    <div class="hidden lg:flex lg:w-[40%] relative overflow-hidden" style="background: linear-gradient(160deg, var(--leaf-600), var(--leaf-500) 55%, var(--grain-600));">
        <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
            <div>
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-white/15 backdrop-blur flex items-center justify-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 2v20M12 2c-4 2-6 5-6 9s2 7 6 9M12 2c4 2 6 5 6 9s-2 7-6 9"/></svg>
                    </div>
                    <span class="font-display text-lg tracking-tight">Bantuan Pangan</span>
                </div>
            </div>

            {{-- Illustration: rice stalks --}}
            <div class="flex justify-center py-8">
                <svg width="220" height="200" viewBox="0 0 220 200" fill="none">
                    <ellipse cx="110" cy="185" rx="90" ry="10" fill="rgba(0,0,0,0.12)"/>
                    <g class="stalk"><path d="M60 185 Q55 120 70 60" stroke="rgba(255,255,255,.85)" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <ellipse cx="70" cy="58" rx="6" ry="11" fill="#F3ECDC" transform="rotate(-15 70 58)"/>
                        <ellipse cx="76" cy="70" rx="5" ry="9" fill="#E6D9BC" transform="rotate(-10 76 70)"/>
                        <ellipse cx="64" cy="70" rx="5" ry="9" fill="#E6D9BC" transform="rotate(15 64 70)"/>
                        <ellipse cx="78" cy="85" rx="5" ry="9" fill="#F3ECDC" transform="rotate(-8 78 85)"/>
                        <ellipse cx="62" cy="85" rx="5" ry="9" fill="#E6D9BC" transform="rotate(12 62 85)"/>
                    </g>
                    <g class="stalk"><path d="M105 185 Q98 110 110 45" stroke="rgba(255,255,255,.95)" stroke-width="3" fill="none" stroke-linecap="round"/>
                        <ellipse cx="110" cy="42" rx="7" ry="13" fill="#F3ECDC" transform="rotate(-12 110 42)"/>
                        <ellipse cx="117" cy="56" rx="6" ry="10" fill="#E6D9BC" transform="rotate(-8 117 56)"/>
                        <ellipse cx="103" cy="56" rx="6" ry="10" fill="#E6D9BC" transform="rotate(14 103 56)"/>
                        <ellipse cx="119" cy="72" rx="6" ry="10" fill="#F3ECDC" transform="rotate(-6 119 72)"/>
                        <ellipse cx="101" cy="72" rx="6" ry="10" fill="#E6D9BC" transform="rotate(10 101 72)"/>
                        <ellipse cx="115" cy="90" rx="5" ry="9" fill="#E6D9BC" transform="rotate(-5 115 90)"/>
                    </g>
                    <g class="stalk"><path d="M150 185 Q156 115 145 65" stroke="rgba(255,255,255,.85)" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <ellipse cx="145" cy="62" rx="6" ry="11" fill="#F3ECDC" transform="rotate(12 145 62)"/>
                        <ellipse cx="151" cy="75" rx="5" ry="9" fill="#E6D9BC" transform="rotate(8 151 75)"/>
                        <ellipse cx="139" cy="75" rx="5" ry="9" fill="#E6D9BC" transform="rotate(-12 139 75)"/>
                        <ellipse cx="152" cy="90" rx="5" ry="9" fill="#F3ECDC" transform="rotate(6 152 90)"/>
                    </g>
                </svg>
            </div>

            <div>
                <p class="font-display text-2xl leading-snug mb-3">Bantuan tepat sasaran,<br/>untuk yang membutuhkan.</p>
                <p class="text-white/75 text-sm leading-relaxed max-w-sm">Setiap pendaftaran diverifikasi dan dinilai secara adil menggunakan sistem pendukung keputusan, sebelum disalurkan ke penerima yang berhak.</p>
                <div class="flex items-center gap-6 mt-6 text-sm text-white/70">
                    <div><span class="font-display text-xl text-white">1×24</span><br/>jam verifikasi</div>
                    <div class="w-px h-8 bg-white/20"></div>
                    <div><span class="font-display text-xl text-white">SAW</span><br/>penilaian adil</div>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT — Form --}}
    <div class="flex-1 flex flex-col items-center justify-center px-5 py-10">
        <div class="w-full max-w-xl">

            <div class="lg:hidden flex items-center gap-2 mb-6 justify-center">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:var(--leaf-500)">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 2v20M12 2c-4 2-6 5-6 9s2 7 6 9M12 2c4 2 6 5 6 9s-2 7-6 9"/></svg>
                </div>
                <span class="font-display text-base">Bantuan Pangan</span>
            </div>

            <div class="mb-7">
                <h1 class="font-display text-[28px] text-[var(--grain-900)] mb-1.5">Daftar sebagai penerima</h1>
                <p class="text-sm" style="color:var(--grain-600)">Lengkapi data berikut untuk mengajukan bantuan pangan.</p>
            </div>

            {{-- Step indicator --}}
            <div class="flex items-center gap-2 mb-8" id="stepIndicator">
                @php $stepNames = ['Akun','Pribadi','Alamat','Ekonomi & Dokumen']; @endphp
                @foreach($stepNames as $i => $name)
                <div class="flex items-center gap-2 flex-1">
                    <div class="step-pill w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold shrink-0 {{ $i === 0 ? 'step-active' : 'step-pending' }}" data-step="{{ $i }}">{{ $i + 1 }}</div>
                    <span class="text-xs font-medium hidden sm:block step-label" style="color:var(--grain-600)">{{ $name }}</span>
                    @if(!$loop->last)<div class="flex-1 h-px" style="background:var(--grain-200)"></div>@endif
                </div>
                @endforeach
            </div>

            <form method="POST" action="/daftar" enctype="multipart/form-data" id="registerForm" novalidate>
                @csrf

                {{-- STEP 1: Akun --}}
                <div class="panel active" data-panel="0">
                    <div class="space-y-4">
                        <div>
                            <label class="field-label">NIK <span style="color:var(--terracotta-500)">*</span></label>
                            <input type="text" name="nik" maxlength="16" inputmode="numeric" value="{{ old('nik') }}" placeholder="16 digit sesuai KTP" class="field-input @error('nik') err @enderror">
                            @error('nik')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="field-label">Email <span style="color:var(--terracotta-500)">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="field-input @error('email') err @enderror">
                            @error('email')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="field-label">Password <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="password" name="password" placeholder="Min. 8 karakter" class="field-input @error('password') err @enderror">
                                @error('password')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="field-label">Konfirmasi <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="password" name="password_confirmation" placeholder="Ulangi password" class="field-input">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STEP 2: Pribadi --}}
                <div class="panel" data-panel="1">
                    <div class="space-y-4">
                        <div>
                            <label class="field-label">Nama Lengkap <span style="color:var(--terracotta-500)">*</span></label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Sesuai KTP" class="field-input @error('nama_lengkap') err @enderror">
                            @error('nama_lengkap')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="field-label">Tempat Lahir <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="field-input @error('tempat_lahir') err @enderror">
                                @error('tempat_lahir')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="field-label">Tanggal Lahir <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="field-input @error('tanggal_lahir') err @enderror">
                                @error('tanggal_lahir')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="field-label">Jenis Kelamin <span style="color:var(--terracotta-500)">*</span></label>
                                <select name="jenis_kelamin" class="field-input @error('jenis_kelamin') err @enderror">
                                    <option value="">Pilih</option>
                                    <option value="L" {{ old('jenis_kelamin')=='L'?'selected':'' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin')=='P'?'selected':'' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="field-label">No HP <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="text" name="no_hp" value="{{ old('no_hp') }}" maxlength="15" placeholder="08xxxxxxxxxx" class="field-input @error('no_hp') err @enderror">
                                @error('no_hp')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label class="field-label">Status Pernikahan <span style="color:var(--terracotta-500)">*</span></label>
                            <select name="status_pernikahan" class="field-input @error('status_pernikahan') err @enderror">
                                <option value="">Pilih</option>
                                <option value="belum_kawin" {{ old('status_pernikahan')=='belum_kawin'?'selected':'' }}>Belum Kawin</option>
                                <option value="kawin" {{ old('status_pernikahan')=='kawin'?'selected':'' }}>Kawin</option>
                                <option value="cerai_hidup" {{ old('status_pernikahan')=='cerai_hidup'?'selected':'' }}>Cerai Hidup</option>
                                <option value="cerai_mati" {{ old('status_pernikahan')=='cerai_mati'?'selected':'' }}>Cerai Mati</option>
                            </select>
                            @error('status_pernikahan')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- STEP 3: Alamat --}}
                <div class="panel" data-panel="2">
                    <div class="space-y-4">
                        <div>
                            <label class="field-label">Alamat Lengkap <span style="color:var(--terracotta-500)">*</span></label>
                            <textarea name="alamat" rows="2" class="field-input @error('alamat') err @enderror">{{ old('alamat') }}</textarea>
                            @error('alamat')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="field-label">RT <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="text" name="rt" value="{{ old('rt') }}" maxlength="5" class="field-input @error('rt') err @enderror">
                                @error('rt')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="field-label">RW <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="text" name="rw" value="{{ old('rw') }}" maxlength="5" class="field-input @error('rw') err @enderror">
                                @error('rw')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="field-label">Kelurahan <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="text" name="kelurahan" value="{{ old('kelurahan') }}" class="field-input @error('kelurahan') err @enderror">
                                @error('kelurahan')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="field-label">Kecamatan <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" class="field-input @error('kecamatan') err @enderror">
                                @error('kecamatan')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STEP 4: Ekonomi + Dokumen --}}
                <div class="panel" data-panel="3">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="field-label">Profesi <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="text" name="profesi" value="{{ old('profesi') }}" class="field-input @error('profesi') err @enderror">
                                @error('profesi')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="field-label">Pendapatan / bulan (Rp) <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="number" name="pendapatan" min="0" value="{{ old('pendapatan') }}" class="field-input @error('pendapatan') err @enderror">
                                @error('pendapatan')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="field-label">Jumlah Tanggungan <span style="color:var(--terracotta-500)">*</span></label>
                                <input type="number" name="jumlah_tanggungan" min="0" value="{{ old('jumlah_tanggungan') }}" class="field-input @error('jumlah_tanggungan') err @enderror">
                                @error('jumlah_tanggungan')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="field-label">Status Rumah <span style="color:var(--terracotta-500)">*</span></label>
                                <select name="status_rumah" class="field-input @error('status_rumah') err @enderror">
                                    <option value="">Pilih</option>
                                    <option value="milik_sendiri" {{ old('status_rumah')=='milik_sendiri'?'selected':'' }}>Milik Sendiri</option>
                                    <option value="sewa" {{ old('status_rumah')=='sewa'?'selected':'' }}>Sewa</option>
                                    <option value="menumpang" {{ old('status_rumah')=='menumpang'?'selected':'' }}>Menumpang</option>
                                    <option value="rumah_dinas" {{ old('status_rumah')=='rumah_dinas'?'selected':'' }}>Rumah Dinas</option>
                                </select>
                                @error('status_rumah')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="field-label">Foto KTP <span style="color:var(--terracotta-500)">*</span></label>
                            <label for="fotoKtpInput" class="upload-zone flex flex-col items-center justify-center gap-2 py-7 px-4" id="uploadZone">
                                <svg id="uploadIcon" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="var(--grain-600)" stroke-width="1.6"><path d="M12 16V4M12 4l-4 4M12 4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                                <span id="uploadText" class="text-sm text-center" style="color:var(--grain-600)">
                                    <span style="color:var(--terracotta-600)" class="font-medium">Klik untuk unggah</span> atau seret file ke sini<br/>
                                    <span class="text-xs">JPG/PNG, maks 2MB</span>
                                </span>
                            </label>
                            <input type="file" name="foto_ktp" id="fotoKtpInput" accept="image/*" class="hidden">
                            @error('foto_ktp')<p class="text-xs mt-1.5" style="color:#C1432F">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Navigation buttons --}}
                <div class="flex items-center justify-between mt-8 pt-5" style="border-top:1px solid var(--grain-200)">
                    <button type="button" id="btnPrev" class="text-sm font-semibold px-5 py-2.5 rounded-lg invisible" style="color:var(--grain-600)" onclick="changeStep(-1)">
                        ← Kembali
                    </button>
                    <a href="{{ route('login') }}" class="text-xs hover:underline sm:hidden" style="color:var(--grain-600)">Sudah punya akun?</a>
                    <button type="button" id="btnNext" class="text-sm font-semibold px-7 py-2.5 rounded-lg text-white transition-transform active:scale-95" style="background:var(--terracotta-500)" onclick="changeStep(1)">
                        Lanjut →
                    </button>
                    <button type="submit" id="btnSubmit" class="text-sm font-semibold px-7 py-2.5 rounded-lg text-white hidden transition-transform active:scale-95" style="background:var(--leaf-500)">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <p class="text-center text-sm mt-6 hidden sm:block" style="color:var(--grain-600)">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold hover:underline" style="color:var(--terracotta-600)">Masuk di sini</a>
            </p>

        </div>
    </div>
</div>

{{-- SUCCESS OVERLAY --}}
<div class="success-overlay" id="successOverlay">
    <div class="success-card bg-white rounded-2xl shadow-2xl max-w-sm w-full mx-4 p-8 text-center">
        <div class="mx-auto mb-5 w-20 h-20 relative">
            <svg width="80" height="80" viewBox="0 0 80 80">
                <circle cx="40" cy="40" r="36" fill="none" stroke="var(--leaf-100)" stroke-width="5"/>
                <circle class="seal-ring" cx="40" cy="40" r="26" fill="none" stroke="var(--leaf-500)" stroke-width="5" stroke-linecap="round" stroke-dasharray="163.3" transform="rotate(-90 40 40)"/>
                <path class="seal-check" d="M28 41 L36 49 L53 30" fill="none" stroke="var(--leaf-600)" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="32" />
            </svg>
        </div>
        <h2 class="font-display text-2xl text-[var(--grain-900)] mb-2">Pendaftaran terkirim</h2>
        <p class="text-sm leading-relaxed mb-1" style="color:var(--grain-600)">
            Akun Anda sedang ditinjau oleh admin.
        </p>
        <p class="text-sm font-semibold mb-6" style="color:var(--terracotta-600)">
            Mohon menunggu maksimal 1×24 jam.
        </p>
        <div class="rounded-xl p-4 mb-6 text-left text-xs leading-relaxed" style="background:var(--grain-100); color:var(--grain-800)">
            Anda akan menerima notifikasi melalui email setelah akun disetujui. Pastikan data dan foto KTP yang diunggah jelas dan sesuai.
        </div>
        <a href="{{ route('login') }}" class="block w-full text-center text-sm font-semibold px-6 py-3 rounded-lg text-white transition-transform active:scale-95" style="background:var(--leaf-500)">
            Kembali ke Halaman Masuk
        </a>
    </div>
</div>

<script>
let currentStep = 0;
const totalSteps = 4;

function updateStepUI() {
    document.querySelectorAll('.panel').forEach(p => p.classList.toggle('active', +p.dataset.panel === currentStep));
    document.querySelectorAll('.step-pill').forEach(pill => {
        const i = +pill.dataset.step;
        pill.classList.remove('step-active','step-done','step-pending');
        if (i < currentStep) { pill.classList.add('step-done'); pill.innerHTML = '✓'; }
        else if (i === currentStep) { pill.classList.add('step-active'); pill.textContent = i + 1; }
        else { pill.classList.add('step-pending'); pill.textContent = i + 1; }
    });
    document.getElementById('btnPrev').classList.toggle('invisible', currentStep === 0);
    document.getElementById('btnNext').classList.toggle('hidden', currentStep === totalSteps - 1);
    document.getElementById('btnSubmit').classList.toggle('hidden', currentStep !== totalSteps - 1);
}

function validateStep(step) {
    const panel = document.querySelector(`.panel[data-panel="${step}"]`);
    let valid = true;
    panel.querySelectorAll('input[name], select[name], textarea[name]').forEach(el => {
        const isFileOptionalCheck = el.type === 'file';
        if (isFileOptionalCheck) return;
        if (!el.value || (el.name === 'password_confirmation' && el.value !== panel.querySelector('[name=password]')?.value)) {
            if (el.hasAttribute('required') !== false) {
                el.classList.add('err');
                valid = false;
            }
        } else {
            el.classList.remove('err');
        }
    });
    if (step === 0) {
        const pw = panel.querySelector('[name=password]').value;
        const pwc = panel.querySelector('[name=password_confirmation]').value;
        const nik = panel.querySelector('[name=nik]').value;
        if (pw.length < 8) { panel.querySelector('[name=password]').classList.add('err'); valid = false; }
        if (pw !== pwc) { panel.querySelector('[name=password_confirmation]').classList.add('err'); valid = false; }
        if (nik.length !== 16) { panel.querySelector('[name=nik]').classList.add('err'); valid = false; }
    }
    return valid;
}

function changeStep(dir) {
    if (dir === 1 && !validateStep(currentStep)) return;
    currentStep = Math.min(totalSteps - 1, Math.max(0, currentStep + dir));
    updateStepUI();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// File upload interactivity
const fotoInput = document.getElementById('fotoKtpInput');
const uploadZone = document.getElementById('uploadZone');
const uploadText = document.getElementById('uploadText');
const uploadIcon = document.getElementById('uploadIcon');

fotoInput.addEventListener('change', () => {
    if (fotoInput.files.length) {
        uploadText.innerHTML = `<span style="color:var(--leaf-600)" class="font-medium">✓ ${fotoInput.files[0].name}</span><br/><span class="text-xs">Klik untuk ganti file</span>`;
        uploadIcon.setAttribute('stroke', 'var(--leaf-500)');
    }
});
['dragover','dragleave','drop'].forEach(evt => {
    uploadZone.addEventListener(evt, e => {
        e.preventDefault();
        uploadZone.classList.toggle('drag', evt === 'dragover');
        if (evt === 'drop' && e.dataTransfer.files.length) {
            fotoInput.files = e.dataTransfer.files;
            fotoInput.dispatchEvent(new Event('change'));
        }
    });
});

// Form submit -> show success overlay (server still processes via normal POST in production;
// here we intercept only when client validation passes, then submit for real)
document.getElementById('registerForm').addEventListener('submit', function(e) {
    if (!validateStep(currentStep)) { e.preventDefault(); return; }
    // Let the real POST happen. The success overlay below is shown server-side
    // via session('success') on redirect back — see note under the code block.
});

// Live-clear error state on input
document.querySelectorAll('.field-input').forEach(el => {
    el.addEventListener('input', () => el.classList.remove('err'));
});

updateStepUI();

@if(session('success'))
document.getElementById('successOverlay').classList.add('show');
@endif
</script>

</body>
</html>
