<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StafController extends Controller
{
    public function index()
    {
        $staf = User::with('poli')
            ->whereIn('role', ['petugas', 'dokter'])
            ->orderBy('nama')
            ->get();

        return view('admin.staf.index', compact('staf'));
    }

    public function create()
    {
        $poli = Poli::orderBy('nama')->get();

        return view('admin.staf.create', compact('poli'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'role' => ['required', Rule::in(['petugas', 'dokter'])],
            'id_poli' => ['nullable', 'required_if:role,dokter', 'exists:poli,id_poli'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'username.unique' => 'Username sudah dipakai.',
            'id_poli.required_if' => 'Dokter wajib memilih poli.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Petugas tidak terikat poli
        if ($data['role'] !== 'dokter') {
            $data['id_poli'] = null;
        }

        $data['is_active'] = true;

        User::create($data);

        return redirect()->route('admin.staf.index')->with('sukses', 'Akun staf berhasil dibuat.');
    }

    public function resetPassword(Request $request, User $staf)
    {
        $this->pastikanStaf($staf);

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8'],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $staf->update(['password' => $data['password']]);

        return back()->with('sukses', "Password {$staf->name} berhasil direset.");
    }

    public function toggleAktif(User $staf)
    {
        $this->pastikanStaf($staf);

        if ($staf->id_user === auth()->id()) {
            return back()->withErrors(['staf' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        $staf->update(['is_active' => ! $staf->is_active]);

        return back()->with('sukses', 'Status akun diperbarui.');
    }

    /** Admin hanya boleh mengurus Petugas dan Dokter. */
    private function pastikanStaf(User $staf): void
    {
        abort_unless(in_array($staf->role, ['petugas', 'dokter'], true), 403);
    }
}