<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuMakanan extends Model
{
    protected $table = 'menu_makanan';

    protected $fillable = [
        'kategori_id',
        'nama_menu',
        'deskripsi',
        'harga',
        'gambar',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriMakanan::class, 'kategori_id');
    }
}