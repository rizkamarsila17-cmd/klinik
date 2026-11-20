<?php

namespace App\Services;

use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Poli;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AntrianService
{
    public function buat(Pasien $pasien, Poli $poli, string $jenis, ?string $keluhan = null): Kunjungan
    {
        if (! in_array($jenis, ['umum', 'bpjs'], true)) {
            throw ValidationException::withMessages(['jenis_pasien' => 'Jenis pasien tidak valid.']);
        }

        return DB::transaction(function () use ($pasien, $poli, $jenis, $keluhan) {
            //agar 2 permintaan tidak valid

            Pasien::where('id_pasien', $pasien->id_pasien)->lockForUpdate()->first();

            $sudahAda = Kunjungan::where('id_pasien', $pasien->id_pasien)
                ->hariIni()
                ->aktif()
                ->exists();

            if ($sudahAda) {
                throw ValidationException::withMessages([
                    'id_pasien' => 'Pasien ini sudah memiliki antrian aktif hari ini.',
                ]);
            }

            $hariIni = now()->toDateString();

            $terakhir = Kunjungan::where('id_poli', $poli->id_poli)
                ->whereDate('tanggal', $hariIni)
                ->lockForUpdate()
                ->max('no_urut') ?? 0;

            $noUrut = $terakhir + 1;

            return Kunjungan::create([
                'id_pasien' => $pasien->id_pasien,
                'id_poli' => $poli->id_poli,
                'tanggal' => $hariIni,
                'no_urut' => $noUrut,
                'no_antrian' => $poli->kode . '-' . str_pad($noUrut, 3, '0', STR_PAD_LEFT),
                'jenis_pasien' => $jenis,
                'keluhan' => $keluhan,
                'status' => Kunjungan::MENUNGGU,
                'biaya_konsultasi' => $jenis === 'bpjs' ? 0 : $poli->biaya_konsultasi,
            ]);
        });
    }

    public function batalkan(Kunjungan $kunjungan): void
    {
        if ($kunjungan->status !== Kunjungan::MENUNGGU) {
            throw ValidationException::withMessages([
                'status' => 'Hanya antrian berstatus Menunggu yang dapat dibatalkan.',
            ]);
        }

        $kunjungan->update(['status' => Kunjungan::BATAL]);
    }
}