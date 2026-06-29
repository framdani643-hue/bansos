<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Bantuan Pangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        .field-input{
            width:100%; border:1.5px solid var(--grain-200); background:#fff;
            border-radius:10px; padding:11px 14px; font-size:14.5px; color:var(--ink);
            transition:border-color .15s, box-shadow .15s;
        }
        .field-input:focus{ outline:none; border-color:var(--terracotta-500); box-shadow:0 0 0 3px rgba(193,98,62,.12); }
        .field-input.err{ border-color:#C1432F; }
        .field-label{ font-size:13px; font-weight:600; color:var(--grain-800); margin-bottom:6px; display:block; }
        .grain-texture{
            background-image: radial-gradient(circle at 20% 30%, rgba(166,124,46,.10) 0, transparent 45%),
                               radial-gradient(circle at 80% 70%, rgba(95,124,76,.12) 0, transparent 50%);
        }
        .stalk{ animation: sway 6s ease-in-out infinite; transform-origin: bottom center; }
        .stalk:nth-child(2){ animation-delay:-1.5s; }
        .stalk:nth-child(3){ animation-delay:-3s; }
        @media (prefers-reduced-motion: no-preference){
            @keyframes sway{ 0%,100%{ transform:rotate(-1.5deg);} 50%{ transform:rotate(1.5deg);} }
        }
        @media (prefers-reduced-motion: reduce){ .stalk{ animation:none; } }
        .btn-primary{ background:var(--terracotta-500); transition:transform .12s, background .15s; }
        .btn-primary:hover{ background:var(--terracotta-600); }
        .btn-primary:active{ transform:scale(.97); }
        .toggle-eye{ cursor:pointer; color:var(--grain-600); }
        .role-tag{ font-size:11px; padding:3px 9px; border-radius:99px; font-weight:600; }
    </style>
</head>
<body class="min-h-screen grain-texture">

<div class="min-h-screen flex">

    {{-- LEFT — Illustration / brand panel --}}
    <div class="hidden lg:flex lg:w-[42%] relative overflow-hidden" style="background: linear-gradient(160deg, var(--leaf-600), var(--leaf-500) 55%, var(--grain-600));">
        <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-white/15 backdrop-blur flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 2v20M12 2c-4 2-6 5-6 9s2 7 6 9M12 2c4 2 6 5 6 9s-2 7-6 9"/></svg>
                </div>
                <span class="font-display text-lg tracking-tight">Bantuan Pangan</span>
            </div>

            <div class="flex justify-center py-8">
                <svg width="200" height="180" viewBox="0 0 220 200" fill="none">
                    <ellipse cx="110" cy="185" rx="90" ry="10" fill="rgba(0,0,0,0.12)"/>
                    <g class="stalk"><path d="M60 185 Q55 120 70 60" stroke="rgba(255,255,255,.85)" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <ellipse cx="70" cy="58" rx="6" ry="11" fill="#F3ECDC" transform="rotate(-15 70 58)"/>
                        <ellipse cx="76" cy="70" rx="5" ry="9" fill="#E6D9BC" transform="rotate(-10 76 70)"/>
                        <ellipse cx="64" cy="70" rx="5" ry="9" fill="#E6D9BC" transform="rotate(15 64 70)"/>
                    </g>
                    <g class="stalk"><path d="M105 185 Q98 110 110 45" stroke="rgba(255,255,255,.95)" stroke-width="3" fill="none" stroke-linecap="round"/>
                        <ellipse cx="110" cy="42" rx="7" ry="13" fill="#F3ECDC" transform="rotate(-12 110 42)"/>
                        <ellipse cx="117" cy="56" rx="6" ry="10" fill="#E6D9BC" transform="rotate(-8 117 56)"/>
                        <ellipse cx="103" cy="56" rx="6" ry="10" fill="#E6D9BC" transform="rotate(14 103 56)"/>
                        <ellipse cx="119" cy="72" rx="6" ry="10" fill="#F3ECDC" transform="rotate(-6 119 72)"/>
                    </g>
                    <g class="stalk"><path d="M150 185 Q156 115 145 65" stroke="rgba(255,255,255,.85)" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <ellipse cx="145" cy="62" rx="6" ry="11" fill="#F3ECDC" transform="rotate(12 145 62)"/>
                        <ellipse cx="151" cy="75" rx="5" ry="9" fill="#E6D9BC" transform="rotate(8 151 75)"/>
                        <ellipse cx="139" cy="75" rx="5" ry="9" fill="#E6D9BC" transform="rotate(-12 139 75)"/>
                    </g>
                </svg>
            </div>

            <div>
                <p class="font-display text-2xl leading-snug mb-3">Selamat datang kembali.</p>
                <p class="text-white/75 text-sm leading-relaxed max-w-sm">Masuk untuk memantau status bantuan, mengelola data penerima, atau menyalurkan bantuan ke masyarakat.</p>
            </div>
        </div>
    </div>

    {{-- RIGHT — Form --}}
    <div class="flex-1 flex flex-col items-center justify-center px-5 py-10">
        <div class="w-full max-w-sm">

            <div class="lg:hidden flex items-center gap-2 mb-8 justify-center">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:var(--leaf-500)">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 2v20M12 2c-4 2-6 5-6 9s2 7 6 9M12 2c4 2 6 5 6 9s-2 7-6 9"/></svg>
                </div>
                <span class="font-display text-base">Bantuan Pangan</span>
            </div>

            <div class="mb-8">
                <h1 class="font-display text-[28px] text-[var(--grain-900)] mb-1.5">Masuk ke akun Anda</h1>
                <p class="text-sm" style="color:var(--grain-600)">Gunakan email dan kata sandi yang terdaftar.</p>
            </div>

            {{-- Status pesan dari server (akun belum verif / ditolak / dll) --}}
            @if($errors->any())
            <div class="mb-5 rounded-xl p-4 text-sm flex items-start gap-2.5" style="background:#FBEAE7; color:#7D3B22;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#C1432F" stroke-width="2" class="shrink-0 mt-0.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v5M12 16h.01"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            @if(session('status'))
            <div class="mb-5 rounded-xl p-4 text-sm flex items-start gap-2.5" style="background:var(--leaf-100); color:var(--leaf-600);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--leaf-600)" stroke-width="2" class="shrink-0 mt-0.5"><circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/></svg>
                <span>{{ session('status') }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="field-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autofocus class="field-input @error('email') err @enderror">
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="field-label !mb-0">Kata Sandi</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-medium hover:underline" style="color:var(--terracotta-600)">Lupa sandi?</a>
                        </div>
                        <div class="relative">
                            <input type="password" name="password" id="passwordField" placeholder="Masukkan kata sandi" class="field-input pr-11">
                            <button type="button" onclick="togglePw()" class="absolute right-3 top-1/2 -translate-y-1/2 toggle-eye">
                                <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-sm cursor-pointer select-none" style="color:var(--grain-700)">
                        <input type="checkbox" name="remember" class="rounded" style="accent-color:var(--terracotta-500)">
                        Ingat saya
                    </label>

                    <button type="submit" class="btn-primary w-full text-white text-sm font-semibold py-3 rounded-lg mt-2">
                        Masuk
                    </button>
                </div>
            </form>

            <div class="flex items-center gap-3 my-6">
                <div class="flex-1 h-px" style="background:var(--grain-200)"></div>
                <span class="text-xs" style="color:var(--grain-400)">atau</span>
                <div class="flex-1 h-px" style="background:var(--grain-200)"></div>
            </div>

            <a href="{{ route('register.masyarakat') }}" class="block w-full text-center text-sm font-semibold py-3 rounded-lg border-2 transition-colors hover:bg-[var(--grain-100)]" style="border-color:var(--grain-200); color:var(--grain-800)">
                Daftar sebagai penerima bantuan
            </a>

            <<p class="text-center text-xs mt-3" style="color:var(--grain-400)">Satu pintu masuk untuk semua peran pengguna</p>

        </div>
    </div>
</div>

<script>
function togglePw(){
    const f = document.getElementById('passwordField');
    const isPw = f.type === 'password';
    f.type = isPw ? 'text' : 'password';
}
document.querySelectorAll('.field-input').forEach(el => el.addEventListener('input', () => el.classList.remove('err')));
</script>

</body>
</html>
