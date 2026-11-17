<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $pasien = Pasien::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                      ->orWhere('nik', 'like', "%{$q}%")
                      ->orWhere('no_RM', 'like', "%{$q}%");
                });
            })
            ->orderBy('no_RM')
            ->get();

            return view('petugas.pasien.index', compact('pasien', 'q'));
    }

    public function create()
    {
        return view('petugas.pasien.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nik' => ['required', 'regex:/^\d{16}$/', 'unique:pasien,nik'],
            'nama' => ['required', 'string', 'max:255'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_pasien' => ['required', Rule::in(['umum', 'bpjs'])],
        ], [
            'nik.regex' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar atas nama pasien lain.',
        ]);

        //agar no RM tdk bentrokkk
        DB::transaction(function () use ($data) {
        $terakhir = Pasien::lockForUpdate()->max('id_pasien') ?? 0;
            $data['no_rm'] = 'RM-' . str_pad($terakhir + 1, 6, '0', STR_PAD_LEFT);
            $data['nama'] = mb_convert_case($data['nama'], MB_CASE_TITLE, 'UTF-8');
            Pasien::create($data);
        });

        return redirect()->route('petugas.pasien.index')->with('sukses', 'Pasien berhasil disimpan.');
    }

    /** inii buat akun APK, atau reset password: keduanya jadi password sementara. */
    public function aturPassword(Request $request, Pasien $pasien)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8'],
        ], [
            'password.min' => 'Password sementara minimal 8 karakter.',
        ]);

        $pasien->update([
            'password' => $data['password'],
            'wajib_gpassword' => true,
        ]);

        return back()->with('sukses', "Password sementara untuk {$pasien->nama} sudah diatur.");
    }
}