<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'tahun_terbit',
        'isbn',
        'deskripsi',
        'stok',
        'cover_image',
        'kategori_id',
    ];


    public function kategori() {
        return $this->belongsTo(Kategori::class, 'kategori_id'); 
    }
}