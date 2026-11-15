<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class pasien extends Authenticatable
{
    protected $table = 'pasien';
    protected $primaryKey = 'id_pasien';

    protected $fillable = [
        'no_rm',
        'nik',
        'nama',
        'tanggal_lahir',
        'jenis_pasien',
        'password',
        'wajib_ganti_password',
        'email',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
            'wajib_ganti_password' => 'boolean',
        ];
    }

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'id_pasien', 'id_pasien');
    }

    public function punyaAkun(): bool
    {
        return $this->password !== null;
    }
}