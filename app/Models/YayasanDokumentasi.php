<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YayasanDokumentasi extends Model
{
    use HasFactory;

    protected $table = 'yayasan_dokumentasi';
    protected $primaryKey = 'id';
    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'tanggal',
        'kategori',
        'urutan'
    ];

    protected $dates = [
        'tanggal', // nama kolom tanggal di database
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
}