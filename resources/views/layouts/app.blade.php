<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sehat Bersama')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-[Inter,sans-serif] bg-[#f3f5f4] text-slate-900">
@php
    $user = auth()->user();
    $menu = match ($user->role) {
        'admin'   => [['Akun Staf', route('admin.staf.index')]],
        'petugas' => [['Antrian', route('petugas.antrian.index')], ['Pasien', route('petugas.pasien.index')], ['Penyerahan Obat', route('petugas.penyerahan-obat.index')], ['Stok dan Harga', route('petugas.stok.index')]],
        'dokter'  => [['Antrian', route('dokter.antrian.index')], ['Riwayat', route('dokter.riwayat.index')], ['Laporan', route('dokter.laporan.index')]],
        default   => [],
    };
    $label = ucfirst($user->role);
@endphp

<div class="flex h-screen overflow-hidden">
    {{-- Sidebar --}}
    <aside class="w-60 h-screen bg-[#0b3b37] text-teal-50 flex flex-col p-4 shrink-0">
        <div class="flex items-center gap-3 mb-8 mt-2 px-1">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-[#0f766e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </div>
            <span class="font-bold text-white">Sehat Bersama</span>
        </div>

        <nav class="space-y-1 flex-1">
           
        @foreach ($menu as [$nama, $url])
            @php
            $aktif = match ($nama) {
            'Antrian' => request()->routeIs($user->role . '.antrian.*'),
            'Riwayat' => request()->routeIs('dokter.riwayat.*'),
            'laporan' => request()->routeIs('dokter.laporan.*'),
            'Pasien' => request()->routeIs('petugas.pasien.*'),
            'Stok dan Harga' => request()->routeIs('petugas.stok.*'),
            'Akun Staf' => request()->routeIs('admin.staf.*'),
            default => false,
            };
        @endphp

    <a href="{{ $url }}"
       class="block rounded-xl px-4 py-3 text-[15px] hover:bg-[#1a5650] {{ $aktif ? 'bg-[#1a5650] font-semibold text-white' : '' }}">
        {{ $nama }}
    </a>
@endforeach

        </nav>

        <div class="px-2 pb-2">
            <p class="font-semibold text-white">{{ $user->nama }}</p>
            @if ($user->role === 'dokter' && $user->poli)
                <p class="text-sm text-teal-100/80">{{ $user->poli->nama }}</p>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm underline text-teal-100 hover:text-white">Keluar</button>
            </form>
        </div>
    </aside>

    {{-- Isi --}}
    <main class="flex-1 min-w-0 h-screen overflow-y-auto p-10">
        @yield('content')
    </main>
</div>
</body>
</html>