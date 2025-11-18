<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $table = 'artikel';

    protected $fillable = [
        'judul',
        'gambar_1',
        'tanggal',
        'penulis',
        'deskripsi_1',
        'materi_pdf',
        'gambar_2',
        'deskripsi_2'
    ];
}
