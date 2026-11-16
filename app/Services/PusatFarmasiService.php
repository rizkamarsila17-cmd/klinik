<?php

namespace App\Services;

use App\Models\Obat;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PusatFarmasiService
{
    public function ambilAcuan(): ?array
    {
        $url = config('services.pusat_farmasi.url');
        $key = config('services.pusat_farmasi.key');

        if (! $url || ! $key) {
            Log::warning('Pusat Farmasi: URL atau API key belum diisi.');
            return null;
        }

        try {
            $response = Http::withHeaders(['X-API-Key' => $key])
                ->timeout(5)
                ->get(rtrim($url, '/') . '/obat-acuan');

            if (! $response->successful()) {
                Log::warning('Pusat Farmasi: status ' . $response->status());
                return null;
            }

            $data = $response->json('data');

            return is_array($data) ? $data : null;
        } catch (\Throwable $e) {
            Log::warning('Pusat Farmasi tidak dapat dihubungi: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Isi harga_jual yang masih kosong. Mengembalikan jumlah obat yang terisi,
     * atau null kalau layanan tidak tersedia.
     */
    public function isiHargaKosong(): ?int
    {
        $acuan = $this->ambilAcuan();

        if ($acuan === null) {
            return null;
        }

        $harga = collect($acuan)->keyBy('kode');
        $terisi = 0;

        Obat::whereNull('harga_jual')->get()->each(function (Obat $obat) use ($harga, &$terisi) {
            $item = $harga->get($obat->kode);

            if ($item && isset($item['harga_acuan']) && is_numeric($item['harga_acuan'])) {
                $obat->harga_jual = (int) $item['harga_acuan'];
                $obat->save();
                $terisi++;
            }
        });

        return $terisi;
    }
}