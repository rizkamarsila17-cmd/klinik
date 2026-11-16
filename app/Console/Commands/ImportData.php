<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Obat;
use App\Models\BatchObat;
use App\Models\Pasien;
use Carbon\Carbon;
use App\Services\PusatFarmasiService;

#[Signature('app:import-data')]
#[Description('')]

class ImportData extends Command
{
    private array $kolomObat = [
        'kode' => 'kode',
        'nama' => 'nama',
        'satuan' => 'satuan',
        'harga_jual' => 'harga_jual',
    ];

    private array $kolomBatch = [
        'kode_obat' => 'kode_obat',
        'no_batch' => 'no_batch',
        'tgl_kadaluarsa' => 'tgl_kadaluarsa',
        'jumlah' => 'jumlah',
    ];

    private array $KolomPasien = [
        'nik' => 'nik',
        'nama' => 'nama',
        'tgl_lahir' => 'tgl_lahir',
        'jenis_pasien' => 'jenis_pasien',
    ];

    public function handle()
    {
        $this->importObat();
        $this->importBatch();
        $this->importPasien();
        $this->isiHargaDariPusatFarmasi();
        
        return self::SUCCESS;
    }

    private function bacaCsv(string $file): array
    {
        $path = database_path('data/' . $file);

        if (! file_exists($path)) {
            $this->error("File tidak ditemukan: $path");
            return [];
        }

        $handle = fopen($path, 'r');
        $header = array_map(fn ($h) => strtolower(trim($h, " \t\n\r\0\x0B\xEF\xBB\xBF")), fgetcsv($handle));
        $rows = [];

        while (($data = fgetcsv($handle)) !== false) {
            if ($data === [null] || count($data) !== count($header)) {
                continue; // lewati baris kosong atau rusak
            }
            $rows[] = array_combine($header, array_map('trim', $data));
        }

        fclose($handle);

        return $rows;
    }

    private function importObat(): void
    {
        $rows = $this->bacaCsv('obat.csv');
        $m = $this->kolomObat;
        $jumlah = 0;

        foreach ($rows as $r) {
            $harga = $r[$m['harga_jual']] ?? '';

            Obat::updateOrCreate(
                ['kode' => $r[$m['kode']]],
                [
                    'nama' => $r[$m['nama']],
                    'satuan' => $r[$m['satuan']],
                    // kosong -> NULL (bukan 0). Kalau sudah terisi di DB, jangan ditimpa NULL.
                    'harga_jual' => $harga === '' ? null : (int) $harga,
                ]
            );
            $jumlah++;
        }

        $this->info("Obat diimpor: $jumlah baris");
    }

    private function importBatch(): void
{
    $rows = $this->bacaCsv('stok_batch.csv');
    $m = $this->kolomBatch;
    $berhasil = 0;
    $dilewati = 0;

    foreach ($rows as $r) {
        $obat = Obat::where('kode', $r[$m['kode_obat']])->first();

        if (! $obat) {
            $this->warn('Obat tidak ditemukan, batch dilewati: ' . $r[$m['no_batch']]);
            $dilewati++;
            continue;
        }

        $batch = BatchObat::firstOrNew(['no_batch' => $r[$m['no_batch']]]);

        // Batch baru: isi stok awal. Batch lama (impor ulang): jangan reset stok_sisa.
        if (! $batch->exists) {
            $batch->jumlah_masuk = (int) $r[$m['jumlah']];
            $batch->stok_sisa = (int) $r[$m['jumlah']];
        }

        $batch->id_obat = $obat->id_obat;
        $batch->tgl_kadaluarsa = $r[$m['tgl_kadaluarsa']];
        $batch->save();
        $berhasil++;
    }

    $this->info("Batch diimpor: $berhasil baris, dilewati: $dilewati");
}

private function parseTanggal(string $tgl): ?string
{
    $tgl = trim($tgl);

    foreach (['d/m/Y', 'Y-m-d', 'd-m-Y'] as $format) {
        try {
            $c = Carbon::createFromFormat('!' . $format, $tgl);
            if ($c && $c->format($format) === $tgl) {
                return $c->format('Y-m-d');
            }
        } catch (\Throwable $e) {
            // coba format berikutnya
        }
    }

    return null;
}

private function nomorRmBerikutnya(): string
{
    $terakhir = Pasien::max('id_pasien') ?? 0;

    return 'RM-' . str_pad($terakhir + 1, 6, '0', STR_PAD_LEFT);
}

private function importPasien(): void
{
    $rows = $this->bacaCsv('pasien.csv');
    $m = $this->KolomPasien;
    $berhasil = 0;
    $ganda = 0;
    $ditolak = 0;

    foreach ($rows as $r) {
        $nik = $r[$m['nik']];

        if (! preg_match('/^\d{16}$/', $nik)) {
            $this->warn("NIK tidak valid, dilewati: $nik");
            $ditolak++;
            continue;
        }

        if (Pasien::where('nik', $nik)->exists()) {
            $ganda++;
            continue;
        }

        $tgl = $this->parseTanggal($r[$m['tgl_lahir']]);
        if ($tgl === null) {
            $this->warn("Tanggal lahir tidak dikenali, dilewati: $nik");
            $ditolak++;
            continue;
        }

        $jenis = strtolower($r[$m['jenis_pasien']] ?? 'umum');

        Pasien::create([
            'no_rm' => $this->nomorRmBerikutnya(),
            'nik' => $nik,
            'nama' => mb_convert_case($r[$m['nama']], MB_CASE_TITLE, 'UTF-8'),
            'tgl_lahir' => $tgl,
            'jenis_pasien' => in_array($jenis, ['umum', 'bpjs'], true) ? $jenis : 'umum',
        ]);
        $berhasil++;
    }

    $this->info("Pasien diimpor: $berhasil, NIK ganda digabung: $ganda, ditolak: $ditolak");
}

private function isiHargaDariPusatFarmasi(): void 
{
    $hasil = app(PusatFarmasiService::class)->isiHargaKosong();

    if ($hasil === null){
        $this->warn('Pusat farmasi tidak ada. harga kosong');
    }
    $this->info("Harga terisi dari pusat farmasi: $hasil obat");
}

}

