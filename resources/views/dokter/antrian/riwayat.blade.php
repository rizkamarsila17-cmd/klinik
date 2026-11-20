@extends('layouts.app')
@section('title', 'Riwayat Pemeriksaan')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-slate-800">Riwayat Pemeriksaan</h1>
    <p class="text-slate-500 mt-1">Daftar pasien yang sudah selesai diperiksa</p>
</div>

<div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <h2 class="font-bold text-lg">Data Pemeriksaan</h2>
        <p class="text-sm text-slate-500 mt-1">
            Riwayat pemeriksaan pasien di poli Anda
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-4 font-semibold">No</th>
                    <th class="px-5 py-4 font-semibold">Pasien</th>
                    <th class="px-5 py-4 font-semibold">No. RM</th>
                    <th class="px-5 py-4 font-semibold">Tanggal</th>
                    <th class="px-5 py-4 font-semibold">Poli</th>
                    <th class="px-5 py-4 font-semibold">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($riwayat as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4 text-slate-500">
                            {{ $riwayat->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-slate-800">
                            {{ $item->pasien->nama ?? '-' }}
                        </td>

                        <td class="px-5 py-4 text-slate-600">
                            {{ $item->pasien->no_RM ?? '-' }}
                        </td>

                        <td class="px-5 py-4 text-slate-600">
                            {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td class="px-5 py-4 text-slate-600">
                            {{ $item->poli->nama ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                {{ $item->status === 'selesai'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-amber-100 text-amber-700' }}">
                                {{ str_replace('_', ' ', ucfirst($item->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center">
                            <div class="text-slate-400 mb-2">
                                Belum ada riwayat pemeriksaan
                            </div>
                            <p class="text-sm text-slate-500">
                                Data pasien yang sudah diperiksa akan muncul di sini.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($riwayat->hasPages())
        <div class="p-5 border-t border-slate-200">
            {{ $riwayat->links() }}
        </div>
    @endif
</div>
@endsection