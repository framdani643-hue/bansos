<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Landing — Masyarakat | Sistem Bantuan Pangan</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root{
            --grain-50:#FBF8F1; --grain-100:#F3ECDC; --grain-200:#E6D9BC;
            --grain-400:#C9A964; --grain-600:#A67C2E; --grain-800:#6B4E1F; --grain-900:#3D2C12;
            --terracotta-500:#C1623E; --terracotta-600:#A24E2F;
            --leaf-500:#5F7C4C; --leaf-600:#4A6339; --leaf-100:#E4EBDB;
            --ink:#2A2620;
        }
        body{ font-family:'Inter',ui-sans-serif,system-ui,sans-serif; background:var(--grain-50); color:var(--ink); }
        .font-display{ font-family:'Fraunces',Georgia,serif; }

        .grain-texture{
            background-image:
                radial-gradient(circle at 20% 30%, rgba(166,124,46,.10) 0, transparent 45%),
                radial-gradient(circle at 80% 70%, rgba(95,124,76,.12) 0, transparent 50%);
        }

        .card{
            background:rgba(255,255,255,.75);
            border:1px solid rgba(230,217,188,.85);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: 0 10px 30px rgba(0,0,0,.04);
        }

        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:.6rem;
            padding:.8rem 1.1rem;
            border-radius:14px;
            font-weight:600;
            font-size:1rem;
            transition: transform .12s, box-shadow .15s, background .15s, border-color .15s;
        }
        .btn:active{ transform: scale(.98); }
        .btn-primary{ background:var(--terracotta-500); color:#fff; }
        .btn-primary:hover{ background:var(--terracotta-600); box-shadow: 0 12px 28px rgba(193,98,62,.22); }
        .btn-outline{ background:rgba(255,255,255,.7); border:1px solid rgba(230,217,188,.95); color:var(--grain-800); }
        .btn-outline:hover{ border-color:rgba(193,98,62,.35); box-shadow: 0 12px 28px rgba(0,0,0,.05); }

        .section-title{ color:var(--grain-900); }
        .muted{ color:var(--grain-600); }

        .icon-pill{
            width:44px; height:44px;
            border-radius:14px;
            display:flex; align-items:center; justify-content:center;
            background:rgba(228,235,219,.9);
            border:1px solid rgba(230,217,188,.95);
        }

        .feature-grid{ display:grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap:1rem; }
        @media (min-width: 768px){ .feature-grid{ gap:1.25rem; } }
    </style>
</head>

<body class="min-h-screen grain-texture">

    {{-- Top Nav --}}
    <nav class="sticky top-0 z-50" style="background: rgba(251,248,241,.72); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-bottom:1px solid rgba(230,217,188,.75);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: rgba(95,124,76,.18); border:1px solid rgba(230,217,188,.85);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--leaf-600)" stroke-width="2">
                        <path d="M12 2v20M12 2c-4 2-6 5-6 9s2 7 6 9M12 2c4 2 6 5 6 9s-2 7-6 9"/>
                    </svg>
                </div>
                <div>
                    <div class="font-display text-lg tracking-tight" style="color:var(--grain-900);">Bantuan Pangan</div>
                    <div class="text-xs" style="color:var(--grain-600);">Sistem untuk masyarakat</div>
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline" style="padding:.55rem .85rem; border-radius:12px; font-size:.9rem;">Masuk</a>
                <a href="{{ route('register.masyarakat') }}" class="btn btn-primary" style="padding:.55rem .85rem; border-radius:12px; font-size:.9rem;">Daftar</a>
            </div>

            <div class="sm:hidden flex items-center gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline" style="padding:.55rem .75rem; border-radius:12px; font-size:.9rem;">Masuk</a>
                <a href="{{ route('register.masyarakat') }}" class="btn btn-primary" style="padding:.55rem .75rem; border-radius:12px; font-size:.9rem;">Daftar</a>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <header class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full" style="background: rgba(228,235,219,.9); border:1px solid rgba(230,217,188,.85);">
                    <span class="text-xs font-semibold" style="color:var(--leaf-600);">Tepat sasaran</span>
                    <span class="text-xs" style="color:var(--grain-600);">berbasis penilaian SAW</span>
                </div>

                <h1 class="font-display section-title text-4xl sm:text-5xl lg:text-6xl leading-[1.03] mt-4 max-w-3xl">
                    Ajukan bantuan pangan
                    <span style="color:var(--terracotta-600);">dengan lebih mudah</span>
                </h1>

                <p class="mt-4 text-base sm:text-lg leading-relaxed muted max-w-2xl">
                    Daftar sebagai penerima bantuan. Data Anda diverifikasi dan dinilai secara adil menggunakan sistem pendukung keputusan.
                </p>

                <div class="mt-7 flex flex-col sm:flex-row gap-3 sm:items-center">
                    <a href="{{ route('register.masyarakat') }}" class="btn btn-primary" style="min-width: 230px;">
                        <span>Daftar sebagai penerima</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline" style="min-width: 190px;">
                        <span>Masuk</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="card rounded-2xl p-5">
                        <div class="text-sm font-semibold" style="color:var(--grain-900);">Verifikasi cepat</div>
                        <div class="text-xs mt-1 muted">1×24 jam (estimasi)</div>
                    </div>
                    <div class="card rounded-2xl p-4">
                        <div class="text-sm font-semibold" style="color:var(--grain-900);">SAW</div>
                        <div class="text-xs mt-1 muted">Penilaian adil & transparan</div>
                    </div>
                    <div class="card rounded-2xl p-4">
                        <div class="text-sm font-semibold" style="color:var(--grain-900);">Pemantauan mudah</div>
                        <div class="text-xs mt-1 muted">Cek status dari dashboard</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="card rounded-[28px] p-7 sm:p-8 lg:p-9">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-display text-2xl" style="color:var(--grain-900);">Ringkasan</div>
                            <div class="text-xs mt-1 muted">Alur untuk masyarakat</div>
                        </div>
                        <div class="icon-pill">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--leaf-600)" stroke-width="2"><path d="M12 2v20M12 2c-4 2-6 5-6 9s2 7 6 9M12 2c4 2 6 5 6 9s-2 7-6 9"/></svg>
                        </div>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: rgba(193,98,62,.12); border:1px solid rgba(193,98,62,.22);">
                                <span class="font-semibold" style="color:var(--terracotta-600);">1</span>
                            </div>
                            <div>
                                <div class="font-semibold" style="color:var(--grain-900);">Daftar akun</div>
                                <div class="text-sm muted mt-1">Isi data dan unggah dokumen KTP</div>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: rgba(95,124,76,.12); border:1px solid rgba(95,124,76,.22);">
                                <span class="font-semibold" style="color:var(--leaf-600);">2</span>
                            </div>
                            <div>
                                <div class="font-semibold" style="color:var(--grain-900);">Verifikasi & penilaian</div>
                                <div class="text-sm muted mt-1">Sistem akan menilai kelayakan sesuai kriteria</div>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: rgba(230,217,188,.75); border:1px solid rgba(230,217,188,.95);">
                                <span class="font-semibold" style="color:var(--grain-800);">3</span>
                            </div>
                            <div>
                                <div class="font-semibold" style="color:var(--grain-900);">Pantau hasil</div>
                                <div class="text-sm muted mt-1">Lihat status pada dashboard Anda</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('register.masyarakat') }}" class="btn btn-primary w-full">
                            <span>Mulai pendaftaran</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                        <div class="text-xs text-center mt-3 muted">Butuh waktu: isi data lengkap agar proses lancar.</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Features --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14 sm:pb-16 lg:pb-20">
        <div class="flex items-end justify-between gap-6">
            <div>
                <h2 class="font-display section-title text-2xl sm:text-3xl">Kenapa sistem ini membantu?</h2>
                <p class="mt-2 muted max-w-2xl">Tujuan kami membuat proses pendaftaran, penilaian, dan pemantauan lebih rapi serta terarah.</p>
            </div>
        </div>

        <div class="mt-8 feature-grid">
            <div class="sm:col-span-6 lg:col-span-4 col-span-12 card rounded-3xl p-7 min-h-[220px]">
                <div class="icon-pill mb-4">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--leaf-600)" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="font-semibold" style="color:var(--grain-900);">Tertata</div>
                <p class="text-sm muted mt-2">Form pendaftaran bertahap agar tidak membingungkan.</p>
            </div>

            <div class="sm:col-span-6 lg:col-span-4 col-span-12 card rounded-3xl p-6">
                <div class="icon-pill mb-4" style="background: rgba(243,236,220,.9);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--terracotta-600)" stroke-width="2"><path d="M12 1v22"/><path d="M17 5l-5-4-5 4"/><path d="M7 19l5 4 5-4"/></svg>
                </div>
                <div class="font-semibold" style="color:var(--grain-900);">Adil</div>
                <p class="text-sm muted mt-2">Kelayakan dinilai menggunakan metode SAW berdasarkan kriteria.</p>
            </div>

            <div class="sm:col-span-6 lg:col-span-4 col-span-12 card rounded-3xl p-6">
                <div class="icon-pill mb-4">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--leaf-600)" stroke-width="2"><path d="M21 15a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="M7 11h10"/></svg>
                </div>
                <div class="font-semibold" style="color:var(--grain-900);">Mudah dipantau</div>
                <p class="text-sm muted mt-2">Status proses dan hasil bisa dilihat di dashboard masyarakat.</p>
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14 sm:pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-start">
            <div class="lg:col-span-5">
                <h2 class="font-display section-title text-2xl sm:text-3xl">Cara kerja</h2>
                <p class="mt-2 muted">Ringkas dan jelas, supaya Anda tahu langkah yang harus dilakukan.</p>

                <div class="mt-6">
                    <a href="{{ route('login') }}" class="btn btn-outline" style="width:100%;">
                        <span>Sudah punya akun? Masuk</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="card rounded-3xl p-6">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center" style="background: rgba(193,98,62,.12); border:1px solid rgba(193,98,62,.22);">
                                <span class="font-semibold" style="color:var(--terracotta-600);">A</span>
                            </div>
                            <div>
                                <div class="font-semibold" style="color:var(--grain-900);">Daftar</div>
                                <div class="text-xs muted">Isi data & unggah dokumen</div>
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-3xl p-6">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center" style="background: rgba(95,124,76,.12); border:1px solid rgba(95,124,76,.22);">
                                <span class="font-semibold" style="color:var(--leaf-600);">B</span>
                            </div>
                            <div>
                                <div class="font-semibold" style="color:var(--grain-900);">Verifikasi</div>
                                <div class="text-xs muted">Cek kelengkapan data</div>
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-3xl p-6">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center" style="background: rgba(230,217,188,.75); border:1px solid rgba(230,217,188,.95);">
                                <span class="font-semibold" style="color:var(--grain-800);">C</span>
                            </div>
                            <div>
                                <div class="font-semibold" style="color:var(--grain-900);">Penilaian SAW</div>
                                <div class="text-xs muted">Hitung kelayakan berdasarkan kriteria</div>
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-3xl p-6">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center" style="background: rgba(193,98,62,.08); border:1px solid rgba(193,98,62,.18);">
                                <span class="font-semibold" style="color:var(--terracotta-600);">D</span>
                            </div>
                            <div>
                                <div class="font-semibold" style="color:var(--grain-900);">Pantau hasil</div>
                                <div class="text-xs muted">Lihat status dan riwayat bantuan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer CTA --}}
    <footer class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14 sm:pb-16">
        <div class="card rounded-[28px] p-8 sm:p-10 lg:p-12">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="font-display text-3xl section-title">Siap mengajukan?</div>
                    <div class="mt-2 muted">Mulai dari pendaftaran. Pastikan data dan dokumen Anda sesuai.</div>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('register.masyarakat') }}" class="btn btn-primary" style="min-width:220px;">Daftar sekarang</a>
                    <a href="{{ route('login') }}" class="btn btn-outline" style="min-width:160px;">Masuk</a>
                </div>
            </div>
        </div>

        <div class="text-center text-xs muted mt-7">
            © {{ date('Y') }} Sistem Bantuan Pangan
        </div>
    </footer>

</body>
</html>

