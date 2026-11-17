@extends('layouts.app')
@section('title', 'Pasien')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Pasien</h1>
    <a href="{{ route('petugas.pasien.create') }}"
       class="bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-xl px-5 py-3">+ Pasien Baru</a>
</div>

<form method="GET" class="flex gap-3 mb-5">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, NIK, atau nomor RM"
           class="flex-1 max-w-xl border border-[#0f766e]/40 rounded-xl px-4 py-3 bg-white">
    <button class="border border-[#0f766e] text-[#0f766e] font-semibold rounded-xl px-6">Cari</button>
</form>

@if (session('sukses'))
    <div class="bg-green-50 text-green-800 rounded-lg p-3 mb-4 text-sm">{{ session('sukses') }}</div>
@endif
@if ($errors->any())
    <div class="bg-red-50 text-red-700 rounded-lg p-3 mb-4 text-sm">{{ $errors->first() }}</div>
@endif

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="text-sm text-slate-500 border-b">
                <th class="px-6 py-4 font-medium">No. RM</th>
                <th class="px-6 py-4 font-medium">Nama</th>
                <th class="px-6 py-4 font-medium">NIK</th>
                <th class="px-6 py-4 font-medium">Akun aplikasi</th>
                <th class="px-6 py-4"></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($pasien as $p)
            <tr class="border-b last:border-0">
                <td class="px-6 py-4 font-semibold">{{ $p->no_RM }}</td>
                <td class="px-6 py-4 font-semibold">{{ $p->nama }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $p->nik }}</td>
                <td class="px-6 py-4">
                    @if ($p->punyaAkun())
                        <span class="text-xs font-semibold bg-green-100 text-green-800 rounded-full px-3 py-1">Aktif</span>
                    @else
                        <span class="text-xs font-semibold bg-slate-200 text-slate-700 rounded-full px-3 py-1">Belum ada</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <form method="POST" action="{{ route('petugas.pasien.password', $p) }}" class="flex gap-2 justify-end">
                        @csrf
                        <input type="text" name="password" placeholder="Password sementara" minlength="8" required
                               class="border rounded-lg px-3 py-2 text-sm w-44">
                        @if ($p->punyaAkun())
                            <button class="border border-slate-400 font-semibold rounded-lg px-3 py-2 text-sm">Reset password</button>
                        @else
                            <button class="bg-[#0f766e] text-white font-semibold rounded-lg px-3 py-2 text-sm">Buat akun</button>
                        @endif
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Pasien tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection