<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';
    protected $primaryKey = 'id_obat';

    protected $fillable = [
        'kode',
        'nama',
        'satuan',
        'harga_jual',
    ];

    public function batch()
    {
        return $this->hasMany(BatchObat::class, 'id_obat', 'id_obat');
    }

    public function resepItem()
    {
        return $this->hasMany(ResepItem::class, 'id_obat', 'id_obat');
    }

    public function stokValid(): int
    {
        return (int) $this->batch()
            ->whereDate('tgl_kadaluarsa', '>=', now()->toDateString())
            ->sum('stok_sisa');
    }

    public function hargaTerisi(): bool
    {
        return $this->harga_jual !== null;
    }

    public function getRouteKeyName(): string 
    {
        return 'id_obat';
    }
}