@extends('layouts.app')
@section('title', 'Akun Staf')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Akun Staf</h1>
    <a href="{{ route('admin.staf.create') }}"
       class="bg-[#0f766e] hover:bg-[#0a5f58] text-white font-semibold rounded-xl px-5 py-3">+ Tambah Staf</a>
</div>

@if (session('sukses'))
    <div class="bg-green-50 text-green-800 rounded-lg p-3 mb-4 text-sm">{{ session('sukses') }}</div>
@endif
@if ($errors->any())
    <div class="bg-red-50 text-red-700 rounded-lg p-3 mb-4 text-sm">{{ $errors->first() }}</div>
@endif

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="text-sm text-slate-500 border-b">
                <th class="px-6 py-4 font-medium">Nama</th>
                <th class="px-6 py-4 font-medium">Username</th>
                <th class="px-6 py-4 font-medium">Peran</th>
                <th class="px-6 py-4 font-medium">Status</th>
                <th class="px-6 py-4"></th>
            </tr>
        </thead>
        <tbody>
        @foreach ($staf as $s)
            <tr class="border-b last:border-0">
                <td class="px-6 py-4 font-semibold">{{ $s->nama }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $s->username }}</td>
                <td class="px-6 py-4">
                    {{ ucfirst($s->role) }}@if ($s->role === 'dokter' && $s->poli) · {{ $s->poli->nama }}@endif
                </td>
                <td class="px-6 py-4">
                    @if ($s->is_active)
                        <span class="text-xs font-semibold bg-green-100 text-green-800 rounded-full px-3 py-1">Aktif</span>
                    @else
                        <span class="text-xs font-semibold bg-slate-200 text-slate-700 rounded-full px-3 py-1">Nonaktif</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-2 justify-end items-center">
                        <form method="POST" action="{{ route('admin.staf.reset', $s) }}"
                              class="flex gap-2" onsubmit="return this.password.value.length >= 8 || (alert('Password minimal 8 karakter'), false)">
                            @csrf
                            <input type="password" name="password" placeholder="Password baru"
                                   class="border rounded-lg px-3 py-2 text-sm w-40">
                            <button class="border border-[#0f766e] text-[#0f766e] font-semibold rounded-lg px-3 py-2 text-sm">
                                Reset password
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.staf.toggle', $s) }}">
                            @csrf
                            @if ($s->is_active)
                                <button class="border border-red-400 text-red-700 font-semibold rounded-lg px-3 py-2 text-sm">Nonaktifkan</button>
                            @else
                                <button class="border border-slate-400 font-semibold rounded-lg px-3 py-2 text-sm">Aktifkan</button>
                            @endif
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection