@extends('layouts.app')
@section('title', 'Tiket Antrian')

@section('content')
<div class="max-w-md mx-auto">
    <div class="flex justify-between items-center mb-5">
        <a href="{{ route('petugas.antrian.index') }}" class="text-[#0f766e] font-semibold">&lsaquo; Ke daftar antrian</a>
        <button onclick="window.print()" class="bg-[#0f766e] text-white font-semibold rounded-xl px-5 py-3">Cetak tiket</button>
    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-[#0b3b37] text-white text-center py-8">
            <p class="font-bold">Klinik Pratama Sehat Bersama</p>
            <p class="text-sm text-teal-100 mt-3">Nomor antrian</p>
            <p class="text-6xl font-extrabold mt-1">{{ $kunjungan->no_antrian }}</p>
        </div>
        <div class="p-6 space-y-3 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Nama pasien</span><b>{{ $kunjungan->pasien->nama }}</b></div>
            <div class="flex justify-between"><span class="text-slate-500">Poli</span><b>{{ $kunjungan->poli->nama }}</b></div>
            <div class="flex justify-between"><span class="text-slate-500">Jenis pasien</span><b>{{ $kunjungan->jenis_pasien === 'bpjs' ? 'BPJS' : 'Umum' }}</b></div>
            <div class="flex justify-between"><span class="text-slate-500">Tanggal</span><b>{{ $kunjungan->tanggal->translatedFormat('d F Y') }}</b></div>
            <div class="flex justify-between border-t border-dashed pt-3"><span class="text-slate-500">Biaya konsultasi</span><b>Rp {{ number_format($kunjungan->biaya_konsultasi, 0, ',', '.') }}</b></div>
            <p class="text-center text-slate-500 pt-2">Mohon menunggu sampai nomor Anda dipanggil.</p>
        </div>
    </div>
</div>
@endsection