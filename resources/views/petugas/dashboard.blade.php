<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas — LINTAS SMK Wikrama Bogor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#FAFAFA] text-[#09090B] antialiased p-6 md:p-10">
    <div class="max-w-3xl mx-auto bg-[#FFFFFF] border border-[#E4E4E7] rounded-xl p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-[#E4E4E7]">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-[#71717A]">LINTAS — Area Petugas Resepsionis</p>
                <h1 class="text-2xl font-semibold tracking-tight mt-1">Dashboard Petugas</h1>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded-lg bg-[#09090B] px-4 py-2 text-sm font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors cursor-pointer"
                >
                    Logout
                </button>
            </form>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] p-4">
                <p class="text-xs uppercase tracking-wider text-[#71717A]">Nama Pengguna</p>
                <p class="text-base font-medium mt-1">{{ auth()->user()->name }}</p>
            </div>
            <div class="rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] p-4">
                <p class="text-xs uppercase tracking-wider text-[#71717A]">Role Aktif</p>
                <p class="text-base font-medium mt-1 uppercase">{{ auth()->user()->role }}</p>
            </div>
        </div>
    </div>
</body>
</html>
