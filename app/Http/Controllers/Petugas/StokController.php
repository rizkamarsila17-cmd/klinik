<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\BatchObat;
use App\Models\Obat;
use App\Models\StokLog;
use App\Services\PusatFarmasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function index()
    {
        $hariIni = now()->toDateString();

        $obat = Obat::query()
            ->withSum(['batch as stok_valid' => fn ($q) => $q->whereDate('tgl_kadaluarsa', '>=', $hariIni)], 'stok_sisa')
            ->orderBy('nama')
            ->get();

        return view('petugas.stok.index', compact('obat'));
    }

    public function create()
    {
        $obat = Obat::orderBy('nama')->get();

        return view('petugas.stok.create', compact('obat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_obat' => ['required', 'exists:obat,id_obat'],
            'no_batch' => ['required', 'string', 'max:100', 'unique:b_obat,no_batch'],
            'tgl_kadaluarsa' => ['required', 'date', 'after_or_equal:today'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000000'],
            'no_faktur' => ['nullable', 'string', 'max:100'],
        ], [
            'no_batch.unique' => 'Nomor batch sudah dipakai. Nomor batch tidak boleh ganda.',
            'tgl_kadaluarsa.after_or_equal' => 'Batch yang sudah kedaluwarsa tidak dapat dicatat sebagai stok masuk.',
            'tgl_kadaluarsa.required' => 'Tanggal kedaluwarsa wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
        ]);

        DB::transaction(function () use ($data) {
            $batch = BatchObat::create([
                'id_obat' => $data['id_obat'],
                'no_batch' => $data['no_batch'],
                'tgl_kadaluarsa' => $data['tgl_kadaluarsa'],
                'jumlah_masuk' => $data['jumlah'],
                'stok_sisa' => $data['jumlah'],
                'no_faktur' => $data['no_faktur'] ?? null,
                'dicatat_oleh' => auth()->user()->id_user,
            ]);

            // Log perubahan stok (opsional O4): siapa, kapan, berapa
            StokLog::create([
                'id_batch' => $batch->id_batch,
                'id_user' => auth()->user()->id_user,
                'tipe' => StokLog::MASUK,
                'jumlah' => $data['jumlah'],
                'keterangan' => 'Stok masuk' . ($batch->no_faktur ? ' faktur ' . $batch->no_faktur : ''),
            ]);
        });

        return redirect()->route('petugas.stok.index')->with('sukses', 'Stok masuk berhasil dicatat.');
    }

    public function ubahHarga(Request $request, Obat $obat)
    {
        $data = $request->validate([
            'harga_jual' => ['required', 'integer', 'min:1', 'max:100000000'],
        ], [
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.integer' => 'Harga jual harus berupa angka.',
            'harga_jual.min' => 'Harga jual minimal Rp 1.',
        ]);

        $obat->update(['harga_jual' => $data['harga_jual']]);

        return back()->with('sukses', "Harga {$obat->nama} diperbarui.");
    }


public function importObat(Request $request)
{
    $request->validate([
        'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
    ]);

    $file = fopen($request->file('file')->getRealPath(), 'r');

    $header = fgetcsv($file);

    if ($header !== ['kode', 'nama', 'satuan', 'harga_jual']) {
        fclose($file);

        return back()->with('gagal', 'Format kolom CSV obat tidak sesuai.');
    }

    $berhasil = 0;
    $gagal = 0;

    while (($row = fgetcsv($file)) !== false) {
        if (count($row) < 4) {
            $gagal++;
            continue;
        }

        [$kode, $nama, $satuan, $harga] = $row;

        if (trim($harga) !== ''&& (!is_numeric($harga) || (int) $harga < 1 )) {
            $gagal++;
            continue;
        }

        try {
            Obat::updateOrCreate(
                ['kode' => trim($kode)],
                [
                    'nama' => trim($nama),
                    'satuan' => trim($satuan),
                    'harga_jual' => trim($harga) === '' ? null : (int) $harga,
                ]
            );

            $berhasil++;
        } catch (\Throwable $e) {
            $gagal++;
        }
    }

    fclose($file);

    return back()->with(
        'sukses',
        "Import obat selesai. Berhasil: {$berhasil}, gagal: {$gagal}."
    );
}


public function importBatch(Request $request)
{
    $request->validate([
        'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
    ]);

    $file = fopen($request->file('file')->getRealPath(), 'r');

    $header = fgetcsv($file);

    if ($header !== ['kode_obat', 'no_batch', 'tgl_kadaluarsa', 'jumlah']) {
        fclose($file);

        return back()->with('gagal', 'Format kolom CSV stok batch tidak sesuai.');
    }

    $berhasil = 0;
    $gagal = 0;

    while (($row = fgetcsv($file)) !== false) {
        if (count($row) < 4) {
            $gagal++;
            continue;
        }

        [$kodeObat, $noBatch, $tanggal, $jumlah] = $row;

        $obat = Obat::where('kode', trim($kodeObat))->first();

        if (!$obat || !$noBatch || !$tanggal || !is_numeric($jumlah) || (int) $jumlah < 1) {
            $gagal++;
            continue;
        }

        if (!strtotime($tanggal) || $tanggal < now()->toDateDtring()) {
            $gagal++;
            continue;
        }

        if (BatchObat::where('no_batch', trim($noBatch))->exists()) {
            $gagal++;
            continue;
        }

        try {
            DB::transaction(function () use ($obat, $noBatch, $tanggal, $jumlah) {
                $batch = BatchObat::create([
                    'id_obat' => $obat->id_obat,
                    'no_batch' => trim($noBatch),
                    'tgl_kadaluarsa' => $tanggal,
                    'jumlah_masuk' => (int) $jumlah,
                    'stok_sisa' => (int) $jumlah,
                    'no_faktur' => null,
                    'dicatat_oleh' => auth()->user()->id_user,
                ]);

                StokLog::create([
                    'id_batch' => $batch->id_batch,
                    'id_user' => auth()->user()->id_user,
                    'tipe' => StokLog::MASUK,
                    'jumlah' => (int) $jumlah,
                    'keterangan' => 'Import stok batch',
                ]);
            });

            $berhasil++;
        } catch (\Throwable $e) {
            $gagal++;
        }
    }

    fclose($file);

    return back()->with(
        'sukses',
        "Import batch selesai. Berhasil: {$berhasil}, gagal: {$gagal}."
    );
}

public function riwayat()
{
    $riwayat = StokLog::with(['batch.obat', 'user'])
        ->latest()
        ->paginate(10);

        return view('petugas.stok.riwayat', compact('riwayat'));
}

public function isiHargaDariPusatFarmasi(PusatFarmasiService $service)
{
    $jumlah = $service->isiHargaKosong();

    if ($jumlah === null) {
        return back()->with('error', 'Pusat Farmasi tidak dapat dihubungi.');
    }

    if ($jumlah === 0) {
        return back()->with('success', 'Tidak ada harga obat kosong yang berhasil diisi.');
    }

    return back()->with('success', "Berhasil mengisi harga {$jumlah} obat dari Pusat Farmasi.");
}

public function isiHargaKosong(PusatFarmasiService $pusatFarmasi)
{
    $jumlah = $pusatFarmasi->isiHargaKosong();

    if ($jumlah === null) {
        return redirect()->route('stok.index')
            ->with('error', 'Pusat Farmasi sedang tidak tersedia.');
    }

    return redirect()->route('stok.index')
        ->with('success', "Berhasil mengisi harga {$jumlah} obat.");
}

}