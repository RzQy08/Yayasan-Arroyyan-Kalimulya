<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YayasanPengurus extends Model
{
    use HasFactory;

    protected $table = 'yayasan_pengurus';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'kutipan',
        'bio',
        'urutan',
        'status_aktif'
    ];

    protected $dates = [
        'tanggal', // nama kolom tanggal di database
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'status_aktif' => 'string',
        'tanggal', // nama kolom tanggal di database
        'created_at',
        'updated_at'
    ];
}