
@extends('layouts.app')
@section('title', 'Detail Penyerahan Obat')

@section('content')
<div class="max-w-5xl">

    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-3xl font-bold">Serahkan Obat</h1>
            <p class="text-slate-500 mt-1">Periksa resep dan ketersediaan obat pasien.</p>
        </div>

        <a href="{{ route('petugas.penyerahan-obat.index') }}"
           class="border border-slate-300 rounded-xl px-4 py-2 font-semibold">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 text-red-700 rounded-lg p-3 mb-4 text-sm">
            @foreach ($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-5">
        <h2 class="text-xl font-bold mb-4">Informasi Pasien</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-slate-500">Nama Pasien</p>
                <p class="font-semibold">{{ $kunjungan->pasien->nama }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">No. Rekam Medis</p>
                <p class="font-semibold">{{ $kunjungan->pasien->no_RM }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">No. Antrian</p>
                <p class="font-semibold">{{ $kunjungan->no_antrian }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Poli</p>
                <p class="font-semibold">{{ $kunjungan->poli->nama ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Jenis Pasien</p>
                <p class="font-semibold">{{ $kunjungan->jenis_pasien === 'bpjs' ? 'BPJS' : 'Umum' }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Diagnosis</p>
                <p class="font-semibold">{{ $kunjungan->diagnosis ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Daftar Resep Obat</h2>
            <p class="text-sm text-slate-500 mt-1">
                Stok dihitung dari batch yang belum kedaluwarsa.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-sm text-slate-500 border-b">
                        <th class="px-6 py-4 font-medium">Obat</th>
                        <th class="px-6 py-4 font-medium">Jumlah</th>
                        <th class="px-6 py-4 font-medium">Stok tersedia</th>
                        <th class="px-6 py-4 font-medium">Harga</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($kunjungan->resepItem as $item)
                    @php
                        $bisaDiserahkan = $item->stok_tersedia >= $item->jumlah
                            && $item->obat
                            && $item->obat->harga_jual !== null;
                    @endphp

                    <tr class="border-b last:border-0">
                        <td class="px-6 py-4 font-semibold">
                            {{ $item->obat->nama ?? '-' }}
                            <p class="text-xs text-slate-500 font-normal">
                                {{ $item->aturan_pakai ?? '-' }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->jumlah }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->stok_tersedia }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($item->obat && $item->obat->harga_jual !== null)
                                Rp {{ number_format($item->obat->harga_jual, 0, ',', '.') }}
                            @else
                                <span class="text-red-600">Belum diisi</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if ($bisaDiserahkan)
                                <span class="bg-green-100 text-green-800 rounded-full px-3 py-1 text-xs font-semibold">
                                    Bisa diserahkan
                                </span>
                            @else
                                <span class="bg-red-100 text-red-800 rounded-full px-3 py-1 text-xs font-semibold">
                                    Beli di luar
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            Tidak ada resep obat.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 mt-5">
        <h2 class="font-bold text-lg mb-2">Informasi</h2>
        <p class="text-sm text-slate-600">
            Jika stok obat tidak mencukupi atau harga belum diisi,
            obat akan ditandai sebagai Beli di luar. Obat tersebut
            tidak mengurangi stok dan tidak dihitung dalam total pembayaran.
        </p>
    </div>
        @if ($kunjungan->status !== \App\Models\Kunjungan::SELESAI)
            <form action="{{ route('petugas.penyerahan-obat.serahkan', $kunjungan) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menyerahkan obat dan menyelesaikan transaksi?')"
                class="mt-5">
                @csrf

                <button type="submit"
                    class="bg-teal-700 hover:bg-teal-800 text-white font-semibold px-6 py-3 rounded-xl transition">
                    Serahkan Obat
                </button>
            </form>
        @endif
    </div>

@if ($kunjungan->status === \App\Models\Kunjungan::SELESAI && $kunjungan->struk)
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mt-6 max-w-5xl">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold">Struk Pembayaran</h2>
            <p class="text-slate-500">Transaksi berhasil diselesaikan</p>
            <p class="text-sm font-semibold text-teal-700 mt-2">
                No. struk: {{ $kunjungan->struk->no_struk }}
            </p>
        </div>

        <div class="border-b pb-4 mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-slate-500">Nama Pasien</p>
                <p class="font-semibold">{{ $kunjungan->pasien->nama }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">No. Rekam Medis</p>
                <p class="font-semibold">{{ $kunjungan->pasien->no_RM }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">No. Antrian</p>
                <p class="font-semibold">{{ $kunjungan->no_antrian }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Poli</p>
                <p class="font-semibold">{{ $kunjungan->poli->nama ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Tanggal</p>
                <p class="font-semibold">{{ $kunjungan->tanggal }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Jenis Pasien</p>
                <p class="font-semibold">{{ strtoupper($kunjungan->jenis_pasien) }}</p>
            </div>
        </div>

        <div class="space-y-3">
            <div class="flex justify-between">
                <span>Biaya Konsultasi</span>
                <span>Rp {{ number_format($kunjungan->struk->total_konsultasi, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Biaya Obat</span>
                <span>Rp {{ number_format($kunjungan->struk->total_obat, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between border-t pt-4 text-lg font-bold">
                <span>Total Pembayaran</span>
                <span>Rp {{ number_format($kunjungan->struk->total_bayar, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button onclick="window.print()"
                class="px-6 py-3 bg-teal-700 text-white rounded-lg hover:bg-teal-800 font-semibold">
                Cetak Struk
            </button>
        </div>
    </div>
@endif

@endsection