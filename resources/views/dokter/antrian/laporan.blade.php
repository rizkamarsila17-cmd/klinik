@extends('layouts.app')
@section('title', 'Laporan Dokter')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-slate-800">Laporan Dokter</h1>
    <p class="text-slate-500 mt-1">
        Ringkasan dan statistik pemeriksaan pasien
    </p>
</div>

<form method="GET" class="bg-white border border-slate-200 rounded-2xl p-5 mb-6">
    <h2 class="font-bold text-lg mb-4">Filter Periode</h2>

    <div class="flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-600 mb-2">Dari tanggal</label>
            <input type="date"
                   name="dari"
                   value="{{ $data['dari'] ?? '' }}"
                   class="border border-slate-300 rounded-xl px-4 py-3">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-600 mb-2">Sampai tanggal</label>
            <input type="date"
                   name="sampai"
                   value="{{ $data['sampai'] ?? '' }}"
                   class="border border-slate-300 rounded-xl px-4 py-3">
        </div>

        <button type="submit"
                class="bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-xl px-5 py-3">
            Tampilkan
        </button>

        <a href="{{ route('dokter.laporan.index') }}"
           class="border border-slate-300 text-slate-600 hover:bg-slate-50 rounded-xl px-5 py-3">
            Reset
        </a>
    </div>
</form>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <p class="text-slate-500 text-sm font-medium">Total Pemeriksaan Selesai</p>
        <h2 class="text-4xl font-bold text-[#0f766e] mt-3">
            {{ number_format($totalPemeriksaan) }}
        </h2>
        <p class="text-sm text-slate-400 mt-2">Jumlah kunjungan selesai</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <p class="text-slate-500 text-sm font-medium">Total Pasien</p>
        <h2 class="text-4xl font-bold text-blue-600 mt-3">
            {{ number_format($totalPasien) }}
        </h2>
        <p class="text-sm text-slate-400 mt-2">Pasien unik yang telah diperiksa</p>
    </div>
</div>

<div class="bg-white border border-slate-200 raounded-2xl p-6">
    <p class="text-slate-500 text-sm font-medium">Total Pendapatan</p>
    <h2 class="text-4xl font-bold text-emerald-600 mt-3">
        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
    </h2>
    <p class="text-sm text-slate-400 mt-2">Total pendapatan dari semua transaksi</p>
</div>

<div class="bg-white border border-slate-200 rounded-2xl overflow-hidden mb-6">
    <div class="p-5 border-b border-slate-200">
        <h2 class="font-bold text-lg">Rekap Pemeriksaan Harian</h2>
        <p class="text-sm text-slate-500 mt-1">Jumlah pemeriksaan berdasarkan tanggal</p>
    </div>

    <div class="p-5 overflow-x-auto">
        @if ($perHari->isNotEmpty())
            @php
                $maksimal = max($perHari->pluck('jumlah')->toArray());
            @endphp

            <div class="space-y-4 min-w-[400px]">
                @foreach ($perHari as $item)
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-medium text-slate-600">
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                            </span>
                            <span class="font-bold text-slate-700">
                                {{ $item->jumlah }} pemeriksaan
                            </span>
                        </div>

                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                            <div class="bg-[#0f766e] h-3 rounded-full"
                                 style="width: {{ ($item->jumlah / $maksimal) * 100 }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-slate-400 py-8">
                Belum ada data pemeriksaan pada periode ini.
            </p>
        @endif
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <h2 class="font-bold text-lg">Rekap Diagnosis</h2>
        <p class="text-sm text-slate-500 mt-1">Diagnosis berdasarkan frekuensi pemeriksaan</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-4 font-semibold">No</th>
                    <th class="px-5 py-4 font-semibold">Diagnosis</th>
                    <th class="px-5 py-4 font-semibold">Jumlah</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($diagnosis as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4 text-slate-500">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4 font-medium text-slate-800">{{ $item->diagnosis }}</td>
                        <td class="px-5 py-4">
                            <span class="inline-flex bg-teal-50 text-teal-700 rounded-full px-3 py-1 font-semibold">
                                {{ $item->jumlah }} kali
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-10 text-center text-slate-400">
                            Belum ada data diagnosis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection