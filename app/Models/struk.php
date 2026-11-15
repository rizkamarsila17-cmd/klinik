<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class struk extends Model
{
    protected $table = 'struk';
    protected $primaryKey = 'id_struk';

    protected $fillable = [
        'id_kunjungan',
        'no_struk',
        'total_konsultasi',
        'total_obat',
        'total_bayar',
    ];

    protected function casts(): array
    {
        return [
            'total_konsultasi' => 'integer',
            'total_obat' => 'integer',
            'total_bayar' => 'integer',
        ];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public static function buatNomor(): string
    {
        $prefix = 'STR-' . now()->format('Ymd') . '-';

        $jumlahHariIni = static::where('no_struk', 'like', $prefix . '%')->count();

        return $prefix . str_pad($jumlahHariIni + 1, 3, '0', STR_PAD_LEFT);
    }
}