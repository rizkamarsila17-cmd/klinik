@extends('layouts.app')
@section('title', 'Catat Stok Masuk')

@section('content')
<h1 class="text-3xl font-bold mb-6">Catat Stok Masuk</h1>

<form method="POST" action="{{ route('petugas.stok.store') }}"
      class="bg-white rounded-2xl border border-slate-200 p-8 max-w-xl space-y-5">
    @csrf

    @if ($errors->any())
        <div class="bg-red-50 text-red-700 rounded-lg p-3 text-sm">
            @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <div>
        <label class="block text-sm font-semibold mb-1.5">Obat</label>
        <select name="id_obat" required class="w-full border border-slate-300 rounded-xl px-4 py-3">
            @foreach ($obat as $o)
                <option value="{{ $o->id_obat }}" @selected(old('id_obat') == $o->id_obat)>{{ $o->nama }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1.5">No. batch</label>
        <input type="text" name="no_batch" value="{{ old('no_batch') }}" placeholder="Contoh: OB-2611-A" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold mb-1.5">Tanggal kedaluwarsa</label>
            <input type="date" name="tgl_kadaluarsa" value="{{ old('tgl_kadaluarsa') }}" required
                   class="w-full border border-slate-300 rounded-xl px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Jumlah</label>
            <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1" placeholder="0" required
                   class="w-full border border-slate-300 rounded-xl px-4 py-3">
        </div>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1.5">No. faktur / PO <span class="font-normal text-slate-400">(opsional)</span></label>
        <input type="text" name="no_faktur" value="{{ old('no_faktur') }}"
               class="w-full border border-slate-300 rounded-xl px-4 py-3">
    </div>

    <div class="flex gap-3">
        <button class="flex-1 bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-xl py-3">Simpan stok masuk</button>
        <a href="{{ route('petugas.stok.index') }}" class="border border-slate-300 rounded-xl px-6 py-3 font-semibold">Batal</a>
    </div>
</form>
@endsection