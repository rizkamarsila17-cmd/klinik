@extends('layouts.app')
@section('title', 'Antrian')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Antrian Hari Ini</h1>
    <a href="{{ route('petugas.antrian.create') }}"
       class="bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-xl px-5 py-3">+ Buat Antrian</a>
</div>

<div class="flex gap-2 mb-5">
    <a href="{{ route('petugas.antrian.index') }}"
       class="rounded-full px-5 py-2 text-sm font-semibold border {{ !$filter ? 'bg-[#0b3b37] text-white' : 'bg-white' }}">Semua</a>
    @foreach ($poli as $p)
        <a href="{{ route('petugas.antrian.index', ['poli' => $p->id_poli]) }}"
           class="rounded-full px-5 py-2 text-sm font-semibold border {{ $filter == $p->id_poli ? 'bg-[#0b3b37] text-white' : 'bg-white' }}">{{ $p->nama }}</a>
    @endforeach
</div>

@if (session('sukses'))
    <div class="bg-green-50 text-green-800 rounded-lg p-3 mb-4 text-sm">{{ session('sukses') }}</div>
@endif
@if ($errors->any())
    <div class="bg-red-50 text-red-700 rounded-lg p-3 mb-4 text-sm">{{ $errors->first() }}</div>
@endif

@php
    $badge = [
        'menunggu' => 'bg-orange-100 text-orange-800',
        'diperiksa' => 'bg-blue-100 text-blue-800',
        'menunggu_obat' => 'bg-purple-100 text-purple-800',
        'selesai' => 'bg-green-100 text-green-800',
        'batal' => 'bg-slate-200 text-slate-700',
    ];
    $teks = [
        'menunggu' => 'Menunggu', 'diperiksa' => 'Diperiksa', 'menunggu_obat' => 'Menunggu obat',
        'selesai' => 'Selesai', 'batal' => 'Batal',
    ];
@endphp

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="text-sm text-slate-500 border-b">
                <th class="px-6 py-4 font-medium">Antrian</th>
                <th class="px-6 py-4 font-medium">Pasien</th>
                <th class="px-6 py-4 font-medium">Poli</th>
                <th class="px-6 py-4 font-medium">Jenis</th>
                <th class="px-6 py-4 font-medium">Keluhan</th>
                <th class="px-6 py-4 font-medium">Status</th>
                <th class="px-6 py-4"></th>
            </tr>
        </thead>
        <tbody>
    @forelse ($antrian as $k)
        <tr class="border-b last:border-0">
            <td class="px-6 py-4 font-bold">{{ $k->no_antrian }}</td>

            <td class="px-6 py-4 font-semibold">{{ $k->pasien->nama }}</td>

            <td class="px-6 py-4">{{ $k->poli->nama }}</td>

            <td class="px-6 py-4">
                {{ strtoupper($k->jenis_pasien) === 'BPJS' ? 'BPJS' : 'Umum' }}
            </td>

            <td class="px-6 py-4 max-w-xs">
                <span class="text-sm text-slate-600">
                    {{ $k->keluhan ?: '-' }}
                </span>
            </td>

            <td class="px-6 py-4">
                <span class="text-xs font-semibold rounded-full px-3 py-1 {{ $badge[$k->status] }}">
                    {{ $teks[$k->status] }}
                </span>
            </td>

            <td class="px-6 py-4 text-right">
                @if ($k->status === 'menunggu')
                    <form method="POST" action="{{ route('petugas.antrian.batal', $k) }}"
                        onsubmit="return confirm('Batalkan antrian {{ $k->no_antrian }}?')">
                        @csrf
                        <button class="border border-red-400 text-red-700 font-semibold rounded-lg px-4 py-2 text-sm">
                            Batalkan
                        </button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                Belum ada antrian hari ini.
            </td>
        </tr>
    @endforelse
</tbody>
    </table>
</div>
@endsection