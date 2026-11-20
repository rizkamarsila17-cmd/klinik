
@extends('layouts.app')
@section('title', 'Penyerahan Obat')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Penyerahan Obat</h1>
    <p class="text-slate-500 mt-1">Daftar pasien yang menunggu penyerahan obat.</p>
</div>

@if (session('sukses'))
    <div class="bg-green-50 text-green-800 rounded-lg p-3 mb-4 text-sm">
        {{ session('sukses') }}
    </div>
@endif

@if ($errors->any())
    <div class="bg-red-50 text-red-700 rounded-lg p-3 mb-4 text-sm">
        {{ $errors->first() }}
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="text-sm text-slate-500 border-b">
                <th class="px-6 py-4 font-medium">No. Antrian</th>
                <th class="px-6 py-4 font-medium">Pasien</th>
                <th class="px-6 py-4 font-medium">Poli</th>
                <th class="px-6 py-4 font-medium">Jenis Pasien</th>
                <th class="px-6 py-4 font-medium">Jumlah Obat</th>
                <th class="px-6 py-4 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($kunjungan as $k)
            <tr class="border-b last:border-0">
                <td class="px-6 py-4 font-bold">{{ $k->no_antrian }}</td>
                <td class="px-6 py-4 font-semibold">{{ $k->pasien->nama }}</td>
                <td class="px-6 py-4">{{ $k->poli->nama ?? '-' }}</td>
                <td class="px-6 py-4">
                    {{ $k->jenis_pasien === 'bpjs' ? 'BPJS' : 'Umum' }}
                </td>
                <td class="px-6 py-4">{{ $k->resepItem->count() }} item</td>
                <td class="px-6 py-4">
                    <a href="{{ route('petugas.penyerahan-obat.show', $k) }}"
                       class="bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-lg px-4 py-2 text-sm">
                        Periksa Resep
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                    Belum ada pasien yang menunggu obat.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
