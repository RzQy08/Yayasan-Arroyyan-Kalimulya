<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YayasanPendiri extends Model
{
    use HasFactory;

    protected $table = 'yayasan_pendiri';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
        'peran',
        'foto',
        'deskripsi',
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