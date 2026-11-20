@extends('layouts.app')
@section('title', 'Riwayat Stok')

@section('content')
<div class="mb-6">
    <h1 calss="text-3xl font-bold">Riwayat Stok Obat</h1>
        <p class="text-sm text-slate-500 mt-2">
            Menampilkan catatan stok obat yang masuk dan keluar
        </p>
</div>

<div class="bg-white rounded-2xl border-slate-200 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr calss="text-sm text-slate-500 border-b">
                <th class="px-6 py-4">Tanggal</th>
                <th class="px-6 py-4">Obat</th>
                <th class="px-6 py-4">Nomor Batch</th>
                <th class="px-6 py-4">Jenis</th>
                <th class="px-6 py-4">Jumlah</th>
                <th class="px-6 py-4">Petugas</th>
                <th class="px-6 py-4">Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($riwayat as $r)
            <tr class="border-b last:border-0">
                <td class="px-6 py-4 text-sm">
                    {{ $r->created_at?->format('d-m-Y H:i') }}
                </td>
                <td class="px-6 py-4 font-semibold">
                    {{ $r->batch?->obat?->nama ?? '-' }}
                </td>
                <td class="px-6 py-4">
                    {{ $r->batch?->no_batch ?? '-' }}
                </td>
                <td class="px-6 py-4">
                    {{ ucfirst($r->tipe) }}
                </td>
                <td class="px-6 py-4">
                    {{ $r->jumlah }}
                </td>
                <td class="px-6 py-4">                        
                    {{ $r->user?->username ?? '-' }}
                </td>
                <td class="px-6 py-4 text-sm">
                    {{ $r->keterangan ?? '-' }}
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                    Belum ada riwayat stok
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $riwayat->links() }}
</div>
@endsection