@extends('layouts.app')
@section('title', 'Periksa Pasien')

@section('content')
<div class="max-w-3xl">
    <div class="flex justify-between items-start mb-5">
        <div>
            <h1 class="text-3xl font-bold">{{ $kunjungan->pasien->nama }}</h1>
            <p class="text-slate-500">{{ $kunjungan->pasien->no_RM }} · {{ $kunjungan->jenis_pasien === 'bpjs' ? 'BPJS' : 'Umum' }}</p>
        </div>
        <span class="bg-[#0b3b37] text-white font-bold rounded-full px-4 py-1.5">{{ $kunjungan->no_antrian }}</span>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 text-red-700 rounded-lg p-3 mb-4 text-sm">
            @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-8 space-y-6">

        {{-- Keluhan Pasien --}}
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <label class="block font-bold text-amber-800 mb-2">Keluhan Pasien</label>
            <p class="text-slate-700 whitespace-pre-line">
                {{ $kunjungan->keluhan ?: 'Pasien tidak mengisi keluhan saat pendaftaran.' }}
            </p>
        </div>

        {{-- Diagnosis: ikut terkirim bersma form Selesai --}}
        <div>
            <label class="block font-bold mb-2">Diagnosis</label>
            <textarea id="diagnosis" name="diagnosis" form="form-selesai" rows="4"
                      class="w-full border border-slate-300 rounded-xl px-4 py-3">{{ old('diagnosis', $kunjungan->diagnosis) }}</textarea>
        </div>

        {{-- Resep --}}
        <div>
            <h2 class="font-bold mb-3">Resep</h2>

            <table class="w-full text-left text-sm mb-4">
                <thead>
                    <tr class="text-slate-500 border-b">
                        <th class="py-2 font-medium">Obat</th>
                        <th class="py-2 font-medium">Jumlah</th>
                        <th class="py-2 font-medium">Aturan pakai</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kunjungan->resepItem as $r)
                    <tr class="border-b">
                        <td class="py-3 font-semibold">{{ $r->obat->nama }}</td>
                        <td class="py-3">{{ $r->jumlah }} {{ $r->obat->satuan }}</td>
                        <td class="py-3">{{ $r->aturan_pakai ?? '-' }}</td>
                        <td class="py-3 text-right">
                            <form method="POST" action="{{ route('dokter.periksa.hapus', [$kunjungan, $r]) }}" class="form-resep">
                                @csrf @method('DELETE')
                                <input type="hidden" name="diagnosis">
                                <button class="text-red-600 font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-slate-500">Belum ada obat (boleh tanpa resep).</td></tr>
                @endforelse
                </tbody>
            </table>

            <form method="POST" action="{{ route('dokter.periksa.tambah', $kunjungan) }}"
                  class="form-resep grid grid-cols-12 gap-2 items-end bg-slate-50 rounded-xl p-4">
                @csrf
                <input type="hidden" name="diagnosis">
                <div class="col-span-5">
                    <label class="block text-xs font-semibold mb-1">Obat</label>
                    <select name="id_obat" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                        @foreach ($obat as $o)
                            <option value="{{ $o->id_obat }}">{{ $o->nama }} ({{ $o->satuan }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold mb-1">Jumlah</label>
                    <input type="number" name="jumlah" min="1" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div class="col-span-3">
                    <label class="block text-xs font-semibold mb-1">Aturan pakai</label>
                    <input type="text" name="aturan_pakai" placeholder="3 x 1 sesudah makan" class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div class="col-span-2">
                    <button class="w-full border border-[#0f766e] text-[#0f766e] font-semibold rounded-lg py-2">+ Tambah</button>
                </div>
            </form>
        </div>

        <form id="form-selesai" method="POST" action="{{ route('dokter.periksa.selesai', $kunjungan) }}"
              class="flex justify-end gap-3">
            @csrf
            <a href="{{ route('dokter.antrian.index') }}" class="border border-slate-300 rounded-xl px-6 py-3 font-semibold">Batal</a>
            <button class="bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-xl px-6 py-3">Selesai periksa</button>
        </form>
    </div>
</div>

<script>
    // Diagnosis yang sudah diketik tidak hilang saat menambah/menghapus obat
    document.querySelectorAll('.form-resep').forEach(f => {
        f.addEventListener('submit', () => {
            f.querySelector('input[name=diagnosis]').value = document.getElementById('diagnosis').value;
        });
    });
</script>
@endsection