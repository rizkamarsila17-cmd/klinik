<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\ResepItem;
use App\Models\BatchObat;
use App\Models\ResepItemBatch;
use App\Models\StokLog;
use App\Models\Struk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
        if ($kunjungan->status === Kunjungan::SELESAI) {
            $kunjungan->load(['pasien', 'poli', 'resepItem.obat', 'struk']);

            return view('petugas.penyerahan-obat.show', compact('kunjungan'));
        }

        if ($kunjungan->status !== Kunjungan::MENUNGGU_OBAT) {
            return redirect()
                ->route('petugas.penyerahan-obat.index')
                ->withErrors(['status' => 'Pasien ini tidak sedang menunggu obat.']);
        }

        $kunjungan->load(['pasien', 'poli', 'resepItem.obat']);

        foreach ($kunjungan->resepItem as $item) {
            $item->stok_tersedia = $item->obat
            ? $item->obat->batch()
                ->whereDate('tgl_kadaluarsa', '>=', now()->toDateString())
                ->sum('stok_sisa')
            : 0;
        }

        return view('petugas.penyerahan-obat.show', compact('kunjungan'));
    }

    public function serahkan(Kunjungan $kunjungan)
    {
    DB::transaction(function () use ($kunjungan) {

        $kunjungan = Kunjungan::where('id_kunjungan', $kunjungan->id_kunjungan)
            ->lockForUpdate()
            ->firstOrFail();

        if ($kunjungan->status !== Kunjungan::MENUNGGU_OBAT) {
            throw ValidationException::withMessages([
                'status' => 'Penyerahan obat sudah diproses atau tidak valid.',
            ]);
        }

        $kunjungan->load('resepItem.obat');

        $totalObat = 0;

        foreach ($kunjungan->resepItem as $item) {

            if ($item->status_serah !== ResepItem::MENUNGGU) {
                continue;
            }

            $harga = $item->obat?->harga_jual;

            $batch = BatchObat::where('id_obat', $item->id_obat)
                ->belumKedaluarsa()
                ->where('stok_sisa', '>', 0)
                ->urutFefo()
                ->lockForUpdate()
                ->get();

            $stokTersedia = $batch->sum('stok_sisa');

            if ($harga === null || $stokTersedia < $item->jumlah) {
                $item->update([
                    'status_serah' => ResepItem::BELI_LUAR,
                    'harga_satuan' => null,
                ]);

                continue;
            }

            $sisa = $item->jumlah;

            foreach ($batch as $b) {
                if ($sisa <= 0) {
                    break;
                }

                $jumlahPakai = min($sisa, $b->stok_sisa);

                $b->decrement('stok_sisa', $jumlahPakai);

                ResepItemBatch::create([
                    'id_resepitem' => $item->id_resepitem,
                    'id_batch' => $b->id_batch,
                    'jumlah' => $jumlahPakai,
                ]);

                StokLog::create([
                    'id_batch' => $b->id_batch,
                    'id_user' => auth()->user()->id_user,
                    'tipe' => StokLog::KELUAR,
                    'jumlah' => $jumlahPakai,
                    'keterangan' => 'Penyerahan obat resep',
                ]);

                $sisa -= $jumlahPakai;
            }

            $item->update([
                'status_serah' => ResepItem::DISERAHKAN,
                'harga_satuan' => $harga,
            ]);

            $totalObat += $item->jumlah * $harga;
        }

        $totalKonsultasi = $kunjungan->jenis_pasien === 'bpjs'
            ? 0
            : (int) $kunjungan->biaya_konsultasi;

        Struk::create([
            'no_struk' => Struk::buatNomor(),
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'total_konsultasi' => $totalKonsultasi,
            'total_obat' => $totalObat,
            'total_bayar' => $totalKonsultasi + $totalObat,
        ]);

        $kunjungan->update([
            'status' => Kunjungan::SELESAI,
        ]);
    });

    return redirect()
    ->route('petugas.penyerahan-obat.show', $kunjungan->id_kunjungan)
    ->with('sukses', 'Obat berhasil diserahkan dan transaksi selesai.');
    }
}
