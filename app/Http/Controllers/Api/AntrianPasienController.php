<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use App\Models\Kunjungan;
use App\Services\AntrianService;
use Illuminate\Http\Request;

class AntrianPasienController extends Controller
{
    public function index()
    {
        return response()->json([
            'poli' => Poli::select(
                'id_poli',
                'kode',
                'nama',
                'biaya_konsultasi'
            )->get(),
        ]);
    }

    public function buat(Request $request, AntrianService $antrianService)
    {
        $data = $request->validate([
            'id_poli' => 'required|exists:poli,id_poli',
            'jenis_pasien' => 'required|in:umum,bpjs',
            'keluhan' => 'nullable|string|max:1000',
        ]);

        $pasien = $request->user();
        $poli = Poli::findOrFail($data['id_poli']);

        $kunjungan = $antrianService->buat(
            $pasien,
            $poli,
            $data['jenis_pasien'],
            $data['keluhan'] ?? null
        );

        return response()->json([
            'message' => 'Antrian berhasil dibuat.',
            'antrian' => $kunjungan,
        ], 201);
    }

    public function saya(Request $request)
    {
        $pasien = $request->user();

        $antrian = Kunjungan::with('poli')
            ->hariIni()
            ->where('id_pasien', $pasien->id_pasien)
            ->latest('id_kunjungan')
            ->first();

        if (!$antrian) {
            return response()->json([
                'message' => 'Anda belum mengambil antrian hari ini.',
                'antrian' => null,
            ]);
        }

        return response()->json([
            'antrian' => $antrian,
        ]);
    }
}