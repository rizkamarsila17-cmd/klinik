@extends('layouts.app')
@section('title', 'Buat Antrian')

@section('content')
<h1 class="text-3xl font-bold mb-6">Buat Antrian</h1>

<div class="bg-white rounded-2xl border border-slate-200 p-8 max-w-xl space-y-5">

    @if ($errors->any())
        <div class="bg-red-50 text-red-700 rounded-lg p-3 text-sm">
            @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    {{-- utk cari pasien --}}
    <form method="GET" action="{{ route('petugas.antrian.create') }}">
        <label class="block text-sm font-semibold mb-1.5">Pasien</label>
        <div class="flex gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, NIK, atau nomor RM"
                   class="flex-1 border border-slate-300 rounded-xl px-4 py-3">
            <button class="border border-[#0f766e] text-[#0f766e] font-semibold rounded-xl px-5">Cari</button>
        </div>
    </form>

    @if ($hasil->isNotEmpty())
        <div class="border rounded-xl divide-y">
            @foreach ($hasil as $h)
                <a href="{{ route('petugas.antrian.create', ['pasien' => $h->id_pasien]) }}"
                   class="block px-4 py-3 hover:bg-teal-50">
                    <span class="font-semibold">{{ $h->nama }}</span> · {{ $h->no_RM }}
                </a>
            @endforeach
        </div>
    @elseif ($q !== '')
        <p class="text-sm text-slate-500">Pasien tidak ditemukan. Daftarkan lebih dulu di menu Pasien.</p>
    @endif

    <form method="POST" action="{{ route('petugas.antrian.store') }}" class="space-y-5">
        @csrf

        @if ($terpilih)
            <input type="hidden" name="id_pasien" value="{{ $terpilih->id_pasien }}">
            <div id="pasien-terpilih"
                data-jenis="{{ $terpilih->jenis_pasien }}"
                class="bg-teal-50 rounded-xl px-4 py-3 flex justify-between items-center">

            <div>
                <p class="font-semibold text-slate-800">{{ $terpilih->nama }}</p>
                <p class="text-sm text-slate-500">
                    NIK: {{ $terpilih->nik }} · No. RM: {{ $terpilih->no_RM }}
                </p>
            </div>

            <span class="text-sm font-medium text-teal-700">Pasien dipilih</span>
            </div>
        @endif

        <div>
            <label class="block text-sm font-semibold mb-1.5">Poli</label>
            <div class="grid grid-cols-2 gap-3">
                @foreach ($poli as $i => $p)
                    <label class="border border-slate-300 rounded-xl px-4 py-3 flex items-center gap-2 has-[:checked]:border-[#0f766e] has-[:checked]:bg-teal-50">
                        <input type="radio" name="id_poli" value="{{ $p->id_poli }}" data-biaya="{{ $p->biaya_konsultasi }}"
                               @checked(old('id_poli', $poli->first()->id_poli) == $p->id_poli)> {{ $p->nama }}
                    </label>
                @endforeach
            </div>
        </div>

        @if ($terpilih)
        <div>
            <label class="block text-sm font-semibold mb-1.5">Jenis Pasien</label>

            <div class="grid grid-cols-2 gap-3">
                <label class="border border-slate-300 rounded-xl px-4 py-3 flex items-center gap-2 has-[:checked]:border-[#0f766e] has-[:checked]:bg-teal-50">
                    <input type="radio" name="jenis_pasien" value="umum"
                        @checked(old('jenis_pasien', 'umum') == 'umum')>
                        Umum
                </label>

                <label class="border border-slate-300 rounded-xl px-4 py-3 flex items-center gap-2 has-[:checked]:border-[#0f766e] has-[:checked]:bg-teal-50">
                    <input type="radio" name="jenis_pasien" value="bpjs"
                        @checked(old('jenis_pasien') == 'bpjs')>
                        BPJS
                    </label>
            </div>
        </div>
        @endif
        <div class="border-t pt-4 flex justify-between items-center">
            <span class="text-slate-600">Biaya konsultasi</span>
            <span id="biaya" class="text-xl font-bold">Rp 0</span>
        </div>

        <button @disabled(! $terpilih)
                class="w-full bg-[#0f766e] hover:bg-[#0a5f58] disabled:opacity-50 text-white font-semibold rounded-xl py-3">
            Buat antrian
        </button>
    </form>
</div>

<script>
    const fmt = n => 'Rp ' + n.toLocaleString('id-ID');

    function hitung() {
        const poli = document.querySelector('input[name=id_poli]:checked');
        const jenis = document.querySelector('input[name=jenis_pasien]:checked');

        const biaya = (poli && jenis && jenis.value === 'umum')
            ? parseInt(poli.dataset.biaya)
            : 0;

        document.getElementById('biaya').textContent = fmt(biaya);
    }

    document.querySelectorAll('input[name=id_poli]').forEach(e => {
        e.addEventListener('change', hitung);
    });
    document.querySelectorAll('input[name=jenis_pasien]').forEach(e => {
    e.addEventListener('change', hitung);
    });

    hitung();
</script>
@endsection