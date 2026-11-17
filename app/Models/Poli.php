<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    protected $table = 'poli';
    protected $primaryKey = 'id_poli';

    protected $fillable = ['kode', 'nama', 'biaya_konsultasi'];

    public function dokter()
    {
        return $this->hasMany(User::class, 'id_poli', 'id_poli');
    }
    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'id_poli', 'id_poli');
    }
    public function getRouteKeyName(){
        return 'id_poli';
    }
}
