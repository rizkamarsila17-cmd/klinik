
@extends('layouts.app')
@section('title', 'Stok dan Harga')

@section('content')
<div class="flex items-center justify-between flex-wrap gap-3 mb-6">
    <h1 class="text-3xl font-bold">Stok dan Harga Obat</h1>

    <div class="flex gap-3 flex-wrap">
        <form action="{{ route('petugas.stok.isi-harga') }}" method="POST">
            @csrf
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-xl font-semibold">
                Isi Harga dari Pusat Farmasi
            </button>
        </form>

        <a href="{{ route('petugas.stok.create') }}"
            class="bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-xl px-5 py-3">
            + Catat Stok Masuk
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <h2 class="font-bold text-lg mb-2">Import Data Obat</h2>
        <p class="text-sm text-slate-500 mb-4">Upload file CSV daftar obat.</p>

        <form action="{{ route('petugas.stok.import-obat') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" accept=".csv,.txt" required
                class="w-full border border-slate-300 rounded-lg p-2 text-sm mb-3">

            <button type="submit"
                class="bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-lg px-4 py-2 text-sm">
                Upload Obat
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <h2 class="font-bold text-lg mb-2">Import Stok Batch</h2>
        <p class="text-sm text-slate-500 mb-4">Upload file CSV stok batch obat.</p>

        <form action="{{ route('petugas.stok.import-batch') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" accept=".csv,.txt" required
                class="w-full border border-slate-300 rounded-lg p-2 text-sm mb-3">

            <button type="submit"
                class="bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-lg px-4 py-2 text-sm">
                Upload Batch
            </button>
        </form>
    </div>
</div>

@if (session('success'))
    <div class="bg-green-50 text-green-800 rounded-lg p-3 mb-4 text-sm">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="bg-red-50 text-red-700 rounded-lg p-3 mb-4 text-sm">
        {{ session('error') }}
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
                <th class="px-6 py-4 font-medium">Obat</th>
                <th class="px-6 py-4 font-medium">Satuan</th>
                <th class="px-6 py-4 font-medium">Stok</th>
                <th class="px-6 py-4 font-medium">Harga jual</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($obat as $o)
                <tr class="border-b last:border-0">
                    <td class="px-6 py-4 font-semibold">{{ $o->nama }}</td>
                    <td class="px-6 py-4">{{ $o->satuan }}</td>
                    <td class="px-6 py-4">{{ (int) $o->stok_valid }}</td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('petugas.stok.harga', $o) }}" class="flex items-center gap-2">
                            @csrf

                            @if ($o->harga_jual !== null)
                                <span class="font-bold w-24">
                                    Rp {{ number_format($o->harga_jual, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-xs font-semibold bg-red-100 text-red-800 rounded-full px-3 py-1 w-24 text-center">
                                    Belum diisi
                                </span>
                            @endif

                            <input type="number" name="harga_jual" min="1" placeholder="Rp" required
                                class="border border-slate-300 rounded-lg px-3 py-2 text-sm w-28">

                            <button type="submit"
                                class="{{ $o->harga_jual !== null ? 'border border-slate-400' : 'bg-[#0f766e] text-white' }} font-semibold rounded-lg px-3 py-2 text-sm">
                                {{ $o->harga_jual !== null ? 'Ubah' : 'Simpan' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                        Belum ada data obat. Jalankan impor data awal.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<p class="text-sm text-slate-500 mt-3">
    Stok yang ditampilkan hanya dari batch yang belum kedaluwarsa.
</p>
@endsection
