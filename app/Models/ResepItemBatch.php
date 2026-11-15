<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResepItemBatch extends Model
{
    protected $table = 'resep_itemb';
    protected $primaryKey = 'id_resepitem_b';

    protected $fillable = [
        'id_resepitem',
        'id_batch',
        'jumlah',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
        ];
    }

    public function resepItem()
    {
        return $this->belongsTo(ResepItem::class, 'id_resepitem', 'id_resepitem');
    }

    public function batch()
    {
        return $this->belongsTo(BatchObat::class, 'id_batch', 'id_batch');
    }
}