<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';
    protected $primaryKey = 'id_kunjungan';

    public const MENUNGGU = 'menunggu';
    public const DIPERIKSA = 'diperiksa';
    public const MENUNGGU_OBAT = 'menunggu_obat';
    public const SELESAI = 'selesai';
    public const BATAL = 'batal';

    public const STATUS_AKTIF = [
        self::MENUNGGU,
        self::DIPERIKSA,
        self::MENUNGGU_OBAT,
    ];

    protected $fillable = [
        'id_pasien',
        'id_poli',
        'id_dokter',
        'tanggal',
        'no_urut',
        'no_antrian',
        'jenis_pasien',
        'status',
        'diagnosis',
        'keluhan',
        'biaya_konsultasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'no_urut' => 'integer',
            'biaya_konsultasi' => 'integer',
        ];
    }

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien');
    }

    public function poli()
    {
        return $this->belongsTo(Poli::class, 'id_poli', 'id_poli');
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'id_dokter', 'id_user');
    }

    public function resepItem()
    {
        return $this->hasMany(ResepItem::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function struk()
    {
        return $this->hasOne(Struk::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function scopeAktif($query)
    {
        return $query->whereIn('status', self::STATUS_AKTIF);
    }

    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', now()->toDateString());
    }

    public function isAktif(): bool
    {
        return in_array($this->status, self::STATUS_AKTIF, true);
    }
    public function getRouteKeyName(): string 
    {
        return 'id_kunjungan';
    }
}   