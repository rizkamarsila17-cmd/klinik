<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\ResepItem;
use Illuminate\Http\Request;

class PenyerahanObatController extends Controller
{
    public function index()
    {
        $kunjungan = Kunjungan::with(['pasien', 'poli', 'resepItem.obat'])
            ->where('status', Kunjungan::MENUNGGU_OBAT)
            ->orderBy('tanggal')
            ->orderBy('no_urut')
            ->get();

            return view('petugas.penyerahan-obat.index', compact('kunjungan'));
    }

    public function show(Kunjungan $kunjungan)
    {
        if ($kunjungan->status !== Kunjungan::MENUNGGU_OBAT){
            return redirect()->route('petugas.penyerahan-obat.index')
            ->withErrors(['status' => 'pasien ini tidak sedang menunggu obat']);
        }

        $kunjungan->load(['pasien', 'poli', 'resepItem.obat']);

        foreach ($kunjungan->resepItem as $item) {
            $item->stok_tersedia = $item->obat
            ? $item->obat->batch()
                ->whereDate('tgl_kadaluarsa', '>=', now()->toDateString())
                ->sum('stok_sisa')
            : 0;
        }

        return view('petugas.penyerahan-obar.show', compact('kunjungan'));
    }
}
