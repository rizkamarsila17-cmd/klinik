<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Poli;
use App\Services\AntrianService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class AntrianController extends Controller
{
    public function index(Request $request)
    {
        $poli = Poli::orderBy('nama')->get();
        $filter = $request->query('poli');

        $antrian = Kunjungan::with(['pasien', 'poli'])
            ->hariini()
            ->when($filter, fn ($q) => $q->where('id_poli', $filter))
            ->orderBy('id_poli')
            ->orderBy('no_urut')
            ->get();

            return view('petugas.antrian.index', compact('antrian', 'poli', 'filter'));
    }
public function store(Request $request, AntrianService $service)
    {
        $data = $request->validate([
            'id_pasien' => ['required', 'exists:pasien,id_pasien'],
            'id_poli' => ['required', 'exists:poli,id_poli'],
            'jenis_pasien' => ['required', Rule::in(['umum', 'bpjs'])],
        ], [
            'id_pasien.required' => 'Pilih pasien terlebih dahulu.',
            'id_poli.required' => 'Poli belum dipilih.',
            'jenis_pasien.required' => 'Jenis pasien belum dipilih.',
        ]);

        $kunjungan = $service->buat(
            Pasien::findOrFail($data['id_pasien']),
            Poli::findOrFail($data['id_poli']),
            $data['jenis_pasien']
        );

        return redirect()->route('petugas.antrian.tiket', $kunjungan);
    }

    public function tiket(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pasien', 'poli']);

        return view('petugas.antrian.tiket', compact('kunjungan'));
    }

    public function batal(Kunjungan $kunjungan, AntrianService $service)
    {
        $service->batalkan($kunjungan);

        return back()->with('sukses', 'Antrian dibatalkan.');
    }
}
