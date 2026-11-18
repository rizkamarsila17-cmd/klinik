<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResepItem extends Model
{
    protected $table = 'resep_item';
    protected $primaryKey = 'id_resepitem';

    public const MENUNGGU = 'menunggu';
    public const DISERAHKAN = 'diserahkan';
    public const BELI_LUAR = 'beli_luar';

    protected $fillable = [
        'id_kunjungan',
        'id_obat',
        'jumlah',
        'aturan_pakai',
        'status_serah',
        'harga_satuan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'integer',
        ];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

    public function batchDipakai()
    {
        return $this->hasMany(ResepItemBatch::class, 'id_resepitem', 'id_resepitem');
    }

    public function isDiserahkan(): bool
    {
        return $this->status_serah === self::DISERAHKAN;
    }

    public function subtotal(): int
    {
        if (! $this->isDiserahkan() || $this->harga_satuan === null) {
            return 0;
        }

        return $this->jumlah * $this->harga_satuan;
    }

    public function getRouteKeyName(): string 
    {
        return 'id_resepitem';
    }
}