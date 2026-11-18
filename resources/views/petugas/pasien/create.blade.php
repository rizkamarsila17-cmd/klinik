@extends('layouts.app')
@section('title', 'Pasien Baru')

@section('content')
<h1 class="text-3xl font-bold mb-6">Pasien Baru</h1>

<form method="POST" action="{{ route('petugas.pasien.store') }}"
      class="bg-white rounded-2xl border border-slate-200 p-8 max-w-xl space-y-5">
    @csrf

    @if ($errors->any())
        <div class="bg-red-50 text-red-700 rounded-lg p-3 text-sm">
            @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <div>
        <label class="block text-sm font-semibold mb-1.5">NIK</label>
        <input type="text" name="nik" value="{{ old('nik') }}" placeholder="16 digit angka" required
               inputmode="numeric" maxlength="16"
               class="w-full border border-slate-300 rounded-xl px-4 py-3">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1.5">Nama lengkap</label>
        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Sesuai KTP" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1.5">Tanggal lahir</label>
        <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1.5">Jenis pasien</label>
        <div class="grid grid-cols-2 gap-3">
            <label class="border border-slate-300 rounded-xl px-4 py-3 flex items-center gap-2 has-[:checked]:border-[#0f766e] has-[:checked]:bg-teal-50">
                <input type="radio" name="jenis_pasien" value="umum" @checked(old('jenis_pasien', 'umum') === 'umum')> Umum
            </label>
            <label class="border border-slate-300 rounded-xl px-4 py-3 flex items-center gap-2 has-[:checked]:border-[#0f766e] has-[:checked]:bg-teal-50">
                <input type="radio" name="jenis_pasien" value="bpjs" @checked(old('jenis_pasien') === 'bpjs')> BPJS
            </label>
        </div>
    </div>

    <div class="flex gap-3">
        <button class="flex-1 bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-xl py-3">Simpan pasien</button>
        <a href="{{ route('petugas.pasien.index') }}" class="border border-slate-300 rounded-xl px-6 py-3 font-semibold">Batal</a>
    </div>
</form>
@endsection