<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Obat;
use App\Models\BatchObat;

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

    public function handle()
    {
        $this->importObat();
        $this->importBatch();
        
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

}

