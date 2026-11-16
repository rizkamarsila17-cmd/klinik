<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BatchObat extends Model
{
    protected $table = 'b_obat';
    protected $primaryKey = 'id_batch';

    protected $fillable = [
        'id_obat',
        'no_batch',
        'tgl_kadaluarsa',
        'jumlah_masuk',
        'stok_sisa',
        'no_faktur',
        'dicatat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tgl_kadaluarsa' => 'date',
            'jumlah_masuk' => 'integer',
            'stok_sisa' => 'integer',
        ];
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh', 'id_user');
    }

    public function resepItemBatch()
    {
        return $this->hasMany(ResepItemBatch::class, 'id_batch', 'id_batch');
    }

    public function stokLog()
    {
        return $this->hasMany(StokLog::class, 'id_batch', 'id_batch');
    }

    public function scopeBelumKedaluarsa(Builder $query): Builder
    {
        return $query->whereDate('tgl_kadaluarsa', '>=', now()->toDateString());
    }

    public function scopeUrutFefo(Builder $query): Builder
    {
        return $query->orderBy('tgl_kadaluarsa', 'asc')->orderBy('id_batch', 'asc');
    }

    public function isKedaluwarsa(): bool
    {
        return $this->tgl_kadaluarsa->lt(now()->startOfDay());
    }

    public function hampirKedaluwarsa(int $hari = 30): bool
    {
        return ! $this->isKedaluwarsa()
            && $this->tgl_kadaluarsa->lte(now()->addDays($hari)->startOfDay());
    }
}