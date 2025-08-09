<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YayasanPencapaian extends Model
{
    use HasFactory;

    protected $table = 'yayasan_pencapaian';
    protected $primaryKey = 'id';
    protected $fillable = [
        'tahun',
        'judul',
        'deskripsi',
        'icon',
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