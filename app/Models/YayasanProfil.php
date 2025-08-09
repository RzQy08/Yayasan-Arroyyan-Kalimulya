<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YayasanProfil extends Model
{
    use HasFactory;

    protected $table = 'yayasan_profil';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_yayasan',
        'slogan',
        'akte_notaris',
        'sk_menhukham',
        'email',
        'telepon',
        'alamat',
        'lingkungan',
        'visi',
        'deskripsi',
        'logo',
        'gambar_latar'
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