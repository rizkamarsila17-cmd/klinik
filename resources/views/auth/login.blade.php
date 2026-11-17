<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Klinik Sehat Bersama</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center p-6 font-[Montserrat,sans-serif] bg-gradient-to-br from-[#e8eceb] to-[#cfe5e0]">

    <div class="w-full max-w-5xl bg-white rounded-[28px] shadow-2xl shadow-teal-900/10 overflow-hidden grid md:grid-cols-2">

        {{-- Panel kiri --}}
        <div class="bg-gradient-to-br from-[#0f766e] to-[#0a3f3a] text-white rounded-[28px] md:rounded-r-[170px] px-10 py-16 flex flex-col items-center justify-center text-center">
            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center mb-5">
                <svg class="w-8 h-8 text-[#0f766e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold mb-5">Selamat Datang!</h1>
            <p class="text-teal-50/90 text-[15px] leading-relaxed max-w-xs mb-8">
                Sistem Informasi Klinik Pratama Sehat Bersama. Masuk untuk mengelola antrian, pemeriksaan, dan obat.
            </p>
            <span class="border border-white/40 rounded-lg px-5 py-2.5 text-sm font-semibold">
                Pasien? Masuk lewat aplikasi di HP
            </span>
        </div>

        {{-- Form kanan --}}
        <form method="POST" action="{{ route('login') }}" class="px-10 md:px-16 py-14 flex flex-col justify-center">
            @csrf
            <h2 class="text-3xl font-extrabold text-center mb-8 text-slate-900">Masuk</h2>

            @error('username')
                <div class="bg-red-50 text-red-700 text-sm rounded-lg p-3 mb-4">{{ $message }}</div>
            @enderror

            <label class="text-sm font-semibold text-slate-900 mb-1.5">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" required autofocus
                   class="w-full bg-[#edf1f0] border border-slate-200 rounded-xl px-4 py-3 mb-4 text-sm focus:outline-none focus:ring-2 focus:ring-[#0f766e]">

            <label class="text-sm font-semibold text-slate-900 mb-1.5">Password</label>
            <input type="password" name="password" placeholder="Password" required
                   class="w-full bg-[#edf1f0] border border-slate-200 rounded-xl px-4 py-3 mb-4 text-sm focus:outline-none focus:ring-2 focus:ring-[#0f766e]">

            <p class="text-sm text-slate-500 text-center mb-4">Lupa password? Hubungi Admin klinik.</p>

            <button type="submit"
                    class="self-center bg-[#0f766e] hover:bg-[#0a5f58] text-white text-sm font-bold tracking-wide rounded-lg px-14 py-3">
                MASUK
            </button>
        </form>
    </div>
</body>
</html>