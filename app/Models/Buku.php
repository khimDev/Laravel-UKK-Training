<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = [
        'kategori_id',
        'kode_buku',
        'judul',
        'penulis',
        'stok',
        'cover'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
