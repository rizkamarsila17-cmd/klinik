<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasienAuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'no_rm' => 'required|string',
            'password' => 'required|string',
        ]);

        $pasien = Pasien::where('no_RM', $data['no_rm'])->first();

        if (!$pasien) {
            return response()->json([
                'message' => 'Nomor rekam medis atau password salah.',
            ], 401);
        }

        if (!$pasien->password) {
            return response()->json([
                'message' => 'Akun belum memiliki password. Silakan hubungi petugas.',
            ], 403);
        }

        if (!Hash::check($data['password'], $pasien->password)) {
            return response()->json([
                'message' => 'Nomor rekam medis atau password salah.',
            ], 401);
        }

        $token = $pasien->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'pasien' => [
                'id_pasien' => $pasien->id_pasien,
                'no_rm' => $pasien->no_RM,
                'nama' => $pasien->nama,
                'nik' => $pasien->nik,
                'jenis_kelamin' => $pasien->jenis_kelamin,
                'tgl_lahir' => $pasien->tgl_lahir,
                'alamat' => $pasien->alamat,
                'telepon' => $pasien->telepon,
                'wajib_gpassword' => $pasien->wajib_gpassword
            ],
        ]);
    }
}