@extends('layouts.app')
@section('title', 'Antrian Poli')

@section('content')
<h1 class="text-3xl font-bold">Antrian {{ auth()->user()->poli->nama ?? 'Poli' }}</h1>
<p class="text-slate-500 mb-6">{{ now()->translatedFormat('l, d F Y') }}</p>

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
    ];
    $teks = ['menunggu' => 'Menunggu', 'diperiksa' => 'Diperiksa', 'menunggu_obat' => 'Menunggu obat', 'selesai' => 'Selesai'];
@endphp

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden max-w-4xl">
    <table class="w-full text-left">
        <thead>
            <tr class="text-sm text-slate-500 border-b">
                <th class="px-6 py-4 font-medium">Antrian</th>
                <th class="px-6 py-4 font-medium">Pasien</th>
                <th class="px-6 py-4 font-medium">Jenis</th>
                <th class="px-6 py-4 font-medium">Status</th>
                <th class="px-6 py-4"></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($antrian as $k)
            <tr class="border-b last:border-0">
                <td class="px-6 py-4 font-bold">{{ $k->no_antrian }}</td>
                <td class="px-6 py-4 font-semibold">{{ $k->pasien->nama }}</td>
                <td class="px-6 py-4">{{ $k->jenis_pasien === 'bpjs' ? 'BPJS' : 'Umum' }}</td>
                <td class="px-6 py-4">
                    <span class="text-xs font-semibold rounded-full px-3 py-1 {{ $badge[$k->status] }}">{{ $teks[$k->status] }}</span>
                </td>
                <td class="px-6 py-4 text-right">
                    @if ($k->status === 'menunggu')
                        <form method="POST" action="{{ route('dokter.periksa.mulai', $k) }}">
                            @csrf
                            <button class="bg-[#0f766e] text-white font-semibold rounded-lg px-4 py-2 text-sm">Periksa</button>
                        </form>
                    @elseif ($k->status === 'diperiksa')
                        <a href="{{ route('dokter.periksa.form', $k) }}"
                           class="inline-block bg-[#0f766e] text-white font-semibold rounded-lg px-4 py-2 text-sm">Lanjutkan</a>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada antrian hari ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection