<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\ResepItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriksaController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $antrian = Kunjungan::with('pasien')
            ->hariIni()
            ->where('id_poli', $user->id_poli)
            ->where('status', '!=', Kunjungan::BATAL)
            ->orderBy('no_urut')
            ->get();

        return view('dokter.antrian.index', compact('antrian'));
    }

    /** Menunggu -> Diperiksa */
    public function mulai(Kunjungan $kunjungan)
    {
        $this->pastikanPoliSama($kunjungan);

        DB::transaction(function () use ($kunjungan) {
            $k = Kunjungan::lockForUpdate()->findOrFail($kunjungan->id_kunjungan);

            if ($k->status !== Kunjungan::MENUNGGU) {
                throw ValidationException::withMessages([
                    'status' => 'Antrian ini tidak berstatus Menunggu, tidak dapat diperiksa.',
                ]);
            }

            $k->update([
                'status' => Kunjungan::DIPERIKSA,
                'id_dokter' => auth()->user()->id_user,
            ]);
        });

        return redirect()->route('dokter.periksa.form', $kunjungan);
    }

    public function form(Kunjungan $kunjungan)
    {
        $this->pastikanPoliSama($kunjungan);

        if ($kunjungan->status !== Kunjungan::DIPERIKSA) {
            return redirect()->route('dokter.antrian.index')
                ->withErrors(['status' => 'Antrian ini tidak sedang diperiksa.']);
        }

        $kunjungan->load(['pasien', 'resepItem.obat']);
        $obat = Obat::orderBy('nama')->get();

        return view('dokter.antrian.periksa', compact('kunjungan', 'obat'));
    }

    public function tambahObat(Request $request, Kunjungan $kunjungan)
    {
        $this->pastikanBisaEditResep($kunjungan);

        $data = $request->validate([
            'id_obat' => ['required', 'exists:obat,id_obat'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:9999'],
            'aturan_pakai' => ['nullable', 'string', 'max:255'],
        ], [
            'jumlah.min' => 'Jumlah obat minimal 1.',
        ]);

        $this->simpanDiagnosisSementara($request, $kunjungan);

        // Stok TIDAK dicek di sini: dokterboleh meresepkan, stok dicek saat penyerahan.
        $kunjungan->resepItem()->create($data + ['status_serah' => ResepItem::MENUNGGU]);

        return back();
    }

    public function hapusObat(Request $request, Kunjungan $kunjungan, ResepItem $item)
    {
        $this->pastikanBisaEditResep($kunjungan);
        abort_unless($item->id_kunjungan === $kunjungan->id_kunjungan, 404);

        $this->simpanDiagnosisSementara($request, $kunjungan);
        $item->delete();

        return back();
    }

    /** Diperiksa -> Menunggu Obat */
    public function selesai(Request $request, Kunjungan $kunjungan)
    {
        $this->pastikanBisaEditResep($kunjungan);

        $data = $request->validate([
            'diagnosis' => ['required', 'string', 'max:2000'],
        ], [
            'diagnosis.required' => 'Diagnosis wajib diisi.',
        ]);

        $kunjungan->update([
            'diagnosis' => $data['diagnosis'],
            'status' => Kunjungan::MENUNGGU_OBAT,
        ]);

        return redirect()->route('dokter.antrian.index')->with('sukses', 'Pemeriksaan selesai, pasien menunggu obat.');
    }

    private function simpanDiagnosisSementara(Request $request, Kunjungan $kunjungan): void
    {
        if ($request->filled('diagnosis')) {
            $kunjungan->update(['diagnosis' => $request->string('diagnosis')->toString()]);
        }
    }

    private function pastikanPoliSama(Kunjungan $kunjungan): void
    {
        abort_unless(
            (int) $kunjungan->id_poli === (int) auth()->user()->id_poli,
            403,
            'Pasien ini bukan dari poli Anda.'
        );
    }

    private function pastikanBisaEditResep(Kunjungan $kunjungan): void
    {
        $this->pastikanPoliSama($kunjungan);

        if ($kunjungan->status !== Kunjungan::DIPERIKSA) {
            throw ValidationException::withMessages([
                'status' => 'Resep hanya dapat diubah saat pasien berstatus Diperiksa.',
            ]);
        }
    }

    public function riwayat()
    {
        $riwayat = Kunjungan::with(['pasien', 'poli', 'resepItem.obat'])
            ->where('id_poli', auth()->user()->id_poli)
            ->whereIn('status', [
                Kunjungan::MENUNGGU_OBAT,
                Kunjungan::SELESAI,
            ])
            ->latest()
            ->paginate(10);

            return view('dokter.antrian.riwayat', compact('riwayat'));
    }

   public function laporan(Request $request)
    {
    $data = $request->validate([
        'dari' => ['nullable', 'date'],
        'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
    ]);

    $query = Kunjungan::query()
        ->where('id_dokter', auth()->user()->id_user)
        ->where('status', Kunjungan::SELESAI);

    if (!empty($data['dari'])) {
        $query->whereDate('tanggal', '>=', $data['dari']);
    }

    if (!empty($data['sampai'])) {
        $query->whereDate('tanggal', '<=', $data['sampai']);
    }

    $totalPemeriksaan = (clone $query)->count();

    $totalPasien = (clone $query)
        ->distinct('id_pasien')
        ->count('id_pasien');

    $totalPendapatan = (clone $query)
        ->join('struk', 'kunjungan.id_kunjungan', '=', 'struk.id_kunjungan')
        ->sum('struk.total_bayar');

    $perHari = (clone $query)
        ->selectRaw('tanggal, COUNT(*) as jumlah')
        ->groupBy('tanggal')
        ->orderBy('tanggal')
        ->get();

    $diagnosis = (clone $query)
        ->whereNotNull('diagnosis')
        ->where('diagnosis', '!=', '')
        ->selectRaw('diagnosis, COUNT(*) as jumlah')
        ->groupBy('diagnosis')
        ->orderByDesc('jumlah')
        ->get();

    return view('dokter.antrian.laporan', compact(
        'totalPemeriksaan',
        'totalPasien',
        'totalPendapatan',
        'perHari',
        'diagnosis',
        'data'
    ));
}
}
