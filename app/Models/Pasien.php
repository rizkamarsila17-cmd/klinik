<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Pasien extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'pasien';
    protected $primaryKey = 'id_pasien';

    protected $fillable = [
    'no_rm',
    'nik',
    'nama',
    'tgl_lahir',
    'jenis_kelamin',
    'telepon',
    'alamat',
    'jenis_pasien',
    'password',
    'wajib_gpassword',
    'email',
];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'tgl_lahir' => 'date',
            'wajib_gpassword' => 'boolean',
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

    public function getRouteKeyName(): string 
    {
        return 'id_pasien';
    }
}