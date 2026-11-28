<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Staf Internal — LINTAS SMK Wikrama Bogor</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/wikrama-logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#FAFAFA] text-[#09090B] antialiased flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-[#FFFFFF] border border-[#E4E4E7] rounded-xl p-8 shadow-xs">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md border border-[#E4E4E7] bg-[#FAFAFA] text-xs font-medium tracking-wide uppercase text-[#52525B]">
                    Portal Internal
                </div>
                <a href="{{ route('public.landing') }}"
                   class="text-xs font-medium text-[#71717A] hover:text-[#09090B] transition-colors">
                    &larr; Kembali ke Beranda
                </a>
            </div>
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/wikrama-logo.svg') }}" alt="Logo SMK Wikrama Bogor" class="h-8 w-8">
                <h1 class="text-2xl font-semibold tracking-tight text-[#09090B]">
                    LINTAS
                </h1>
            </div>
            <p class="text-sm text-[#71717A] mt-1.5">
                Layanan Integrasi Tamu &amp; Studi Banding — SMK Wikrama Bogor
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-2">
                    Email Staf
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@smkwikrama.sch.id"
                    class="w-full rounded-lg border border-[#E4E4E7] bg-[#FFFFFF] px-3.5 py-2.5 text-sm text-[#09090B] placeholder:text-[#A1A1AA] focus:border-[#09090B] focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-2">
                    Kata Sandi
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full rounded-lg border border-[#E4E4E7] bg-[#FFFFFF] px-3.5 py-2.5 text-sm text-[#09090B] placeholder:text-[#A1A1AA] focus:border-[#09090B] focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-[#09090B] px-4 py-2.5 text-sm font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors cursor-pointer"
            >
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-[#E4E4E7] text-center">
            <p class="text-xs text-[#71717A]">
                Akses terbatas untuk Admin Humas &amp; Petugas Resepsionis.
            </p>
        </div>
    </div>
</body>
</html>
