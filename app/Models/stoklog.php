<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stoklog extends Model
{
    protected $table = 'stok_log';
    protected $primaryKey = 'id_stok_log';

    public const MASUK = 'masuk';
    public const KELUAR = 'keluar';

    protected $fillable = [
        'id_batch',
        'id_user',
        'tipe',
        'jumlah',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
        ];
    }

    public function batch()
    {
        return $this->belongsTo(BatchObat::class, 'id_batch', 'id_batch');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}