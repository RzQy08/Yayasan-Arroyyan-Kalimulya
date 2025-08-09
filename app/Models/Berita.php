<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';
    protected $primaryKey = 'id_berita';
    protected $fillable = [
        'judul',
        'isi_berita',
        'gambar',
        'kategori',
        'tanggal_publikasi',
        'link',
        'id_program',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'kategori' => 'string',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program');
    }

    public function galeriBerita()
    {
        return $this->hasMany(GaleriBerita::class, 'id_berita', 'id_berita');
    }
}