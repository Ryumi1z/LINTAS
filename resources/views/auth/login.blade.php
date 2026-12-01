<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Staf Internal — LINTAS SMK Wikrama Bogor</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wikrama.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','sans-serif'],mono:['JetBrains Mono','monospace']}}}}</script>
    <style>
        body { -webkit-font-smoothing: antialiased; }
        .left-panel-bg {
            background-color: #0F172A;
            background-image:
                linear-gradient(180deg, rgba(9, 13, 22, 0.90) 0%, rgba(9, 13, 22, 0.40) 45%, rgba(9, 13, 22, 0.92) 100%),
                url('{{ asset('images/login.jpg') }}');
            background-size: cover;
            background-position: center bottom;
            background-repeat: no-repeat;
            position: relative; overflow: hidden;
        }
        .hero-text-shadow {
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5), 0 1px 3px rgba(0, 0, 0, 0.7);
        }
        .hero-subtext-shadow {
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.6);
        }
        .login-card {
            opacity: 0;
            transform: translateY(16px);
            animation: loginIn 0.6s cubic-bezier(0.16,1,0.3,1) 0.1s forwards;
        }
        @keyframes loginIn {
            to { opacity: 1; transform: translateY(0); }
        }
        .input-field {
            width: 100%; border-radius: 8px;
            border: 1px solid #E2E8F0; background: #fff;
            padding: 10px 14px; font-size: 14px; color: #0F172A;
            outline: none; transition: border-color 0.15s, box-shadow 0.15s;
            font-family: inherit;
        }
        .input-field::placeholder { color: #94A3B8; }
        .input-field:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
        }
        .btn-submit {
            width: 100%; border-radius: 8px; background: #0F172A;
            color: #fff; padding: 11px 20px; font-size: 14px; font-weight: 600;
            border: none; cursor: pointer;
            transition: background 0.15s, transform 0.1s;
        }
        .btn-submit:hover { background: #1E293B; }
        .btn-submit:active { transform: scale(0.99); }
    </style>
</head>
<body class="min-h-screen font-sans text-[#0F172A] flex">

    {{-- LEFT PANEL: Brand with Photo Background --}}
    <div class="hidden lg:flex lg:w-5/12 xl:w-1/2 left-panel-bg flex-col justify-between p-10 xl:p-12 relative z-10">
        <div>
            <div class="flex items-center gap-3 mb-10 drop-shadow-md">
                <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" class="h-10 w-10 object-contain drop-shadow-sm">
                <span class="text-white text-lg font-bold tracking-tight drop-shadow-sm">LINTAS</span>
            </div>
            <h1 class="text-3xl xl:text-4xl font-bold text-white leading-tight tracking-tight hero-text-shadow">
                Layanan Integrasi<br>
                <span class="text-emerald-400">Tamu &amp; Studi</span><br>
                Banding Terjadwal.
            </h1>
            <p class="text-slate-200 text-sm mt-5 leading-relaxed max-w-sm hero-subtext-shadow font-normal">
                Portal internal untuk Admin Humas dan Petugas Resepsionis SMK Wikrama Bogor dalam mengelola kunjungan secara efisien.
            </p>
        </div>

        {{-- 3 Feature Points (Tanpa Card) --}}
        <div class="space-y-3">
            <div class="flex items-center gap-3 text-xs text-slate-200 hero-subtext-shadow">
                <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 flex-shrink-0 shadow-sm"></div>
                <span>Verifikasi pengajuan kunjungan secara transaksional</span>
            </div>
            <div class="flex items-center gap-3 text-xs text-slate-200 hero-subtext-shadow">
                <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 flex-shrink-0 shadow-sm"></div>
                <span>Check-in &amp; kalung identitas tamu berbasis kode unik</span>
            </div>
            <div class="flex items-center gap-3 text-xs text-slate-200 hero-subtext-shadow">
                <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 flex-shrink-0 shadow-sm"></div>
                <span>Riwayat kunjungan &amp; ekspor rekap Excel / PDF</span>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL: Login Form --}}
    <div class="flex-1 flex flex-col items-center justify-center p-6 sm:p-10 bg-[#F8FAFC]">
        <div class="w-full max-w-sm login-card">

            {{-- Mobile brand --}}
            <div class="flex items-center gap-2.5 mb-8 lg:hidden">
                <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo" class="h-8 w-8 object-contain">
                <span class="text-sm font-semibold text-[#0F172A]">LINTAS — SMK Wikrama Bogor</span>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 shadow-sm">
                <div class="mb-6">
                    <span class="inline-flex items-center rounded-full bg-[#ECFDF5] text-[#059669] text-[11px] font-medium px-2.5 py-1 border border-[#A7F3D0]">
                        Portal Internal
                    </span>
                    <h2 class="text-xl font-bold tracking-tight text-[#0F172A] mt-3">Masuk ke Sistem</h2>
                    <p class="text-sm text-[#64748B] mt-1">Gunakan akun staf yang diberikan oleh admin.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#475569] mb-1.5">
                            Email Staf
                        </label>
                        <input
                            id="email" name="email" type="email"
                            value="{{ old('email') }}"
                            required autofocus autocomplete="email"
                            placeholder="nama@smkwikrama.sch.id"
                            class="input-field"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#475569] mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                id="password" name="password" type="password"
                                required autocomplete="current-password"
                                placeholder="••••••••"
                                class="input-field pr-10"
                            >
                            <button type="button" id="toggle-password"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#94A3B8] hover:text-[#475569] transition-colors"
                                    tabindex="-1">
                                <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="eye-off-icon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit mt-2">
                        Masuk ke Sistem
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-[#E2E8F0] flex items-center justify-between">
                    <p class="text-xs text-[#94A3B8]">
                        Hanya untuk Admin &amp; Petugas
                    </p>
                    <a href="{{ route('public.landing') }}"
                       class="text-xs font-medium text-[#059669] hover:text-[#047857] transition-colors">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('toggle-password');
        const pwInput   = document.getElementById('password');
        const eyeOn     = document.getElementById('eye-icon');
        const eyeOff    = document.getElementById('eye-off-icon');
        toggleBtn.addEventListener('click', () => {
            const isHidden = pwInput.type === 'password';
            pwInput.type   = isHidden ? 'text' : 'password';
            eyeOn.classList.toggle('hidden', isHidden);
            eyeOff.classList.toggle('hidden', !isHidden);
        });
    </script>
</body>
</html>
