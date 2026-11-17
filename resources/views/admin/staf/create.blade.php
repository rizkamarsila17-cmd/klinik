@extends('layout.app')
@section('title', 'Tambah Staf')

@section('content')
<h1 class="text-3xl font-bold mb-6">TAMBAH STAF</h1>

<form method="POST" action="{{ route('admin.staf.store') }}"
class="bg-white rounded-2xl border border-slate-200 p-8 max-w-xl1 space-y-5"
x-data>
@csrf 

@if ($errors->anyn())
    <div class="bg-red-50 text-red-700 rounded-lg p-3 text-sm">
        @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif

<div>
        <label class="block text-sm font-semibold mb-1.5">Nama lengkap</label>
        <input type="text" name="name" value="{{ old('nama') }}" placeholder="Nama staf" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1.5">Username</label>
        <input type="text" name="username" value="{{ old('username') }}" placeholder="Untuk login" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold mb-1.5">Peran</label>
            <select name="role" id="role" class="w-full border border-slate-300 rounded-xl px-4 py-3">
                <option value="petugas" @selected(old('role') === 'petugas')>Petugas</option>
                <option value="dokter" @selected(old('role') === 'dokter')>Dokter</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Poli (khusus Dokter)</label>
            <select name="id_poli" id="id_poli" class="w-full border border-slate-300 rounded-xl px-4 py-3">
                @foreach ($poli as $p)
                    <option value="{{ $p->id_poli }}" @selected(old('id_poli') == $p->id_poli)>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1.5">Password awal</label>
        <input type="password" name="password" placeholder="Minimal 8 karakter" required minlength="8"
               class="w-full border border-slate-300 rounded-xl px-4 py-3">
    </div>

    <div class="flex gap-3">
        <button class="flex-1 bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-xl py-3">Simpan akun</button>
        <a href="{{ route('admin.staf.index') }}" class="border border-slate-300 rounded-xl px-6 py-3 font-semibold">Batal</a>
    </div>
</form>

<script>
    const role = document.getElementById('role');
    const poli = document.getElementById('id_poli');
    function atur() { poli.disabled = role.value !== 'dokter'; poli.classList.toggle('opacity-50', poli.disabled); }
    role.addEventListener('change', atur);
    atur();
</script>
@endsection