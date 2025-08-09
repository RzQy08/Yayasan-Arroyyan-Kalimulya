<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'galeri';
    protected $primaryKey = 'id_galeri';
    protected $fillable = [
        'id_program',
        'judul',
        'deskripsi',
        'gambar',
        'tanggal_upload',
        'kategori',
        'link_asli',
    ];

    // Tambahkan ini untuk akses mudah ke atribut tambahan
    protected $appends = ['frontend_category', 'program_slug'];

    public function program()
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program');
    }

    // Relasi ke tabel galeri_foto
    public function fotos()
    {
        return $this->hasMany(GaleriFoto::class, 'id_galeri', 'id_galeri');
    }

    // Helper method to map kategori to frontend category
    public function getFrontendCategoryAttribute()
    {
        $categoryMap = [
            'Kegiatan' => 'event',
            'Dokumentasi' => 'sport',
            'Pengumuman' => 'art'
        ];
        
        return $categoryMap[$this->kategori] ?? 'education';
    }

    // Helper method to get program slug
    public function getProgramSlugAttribute()
    {
        return strtolower($this->program->nama_program);
    }

    protected $casts = [
        'tanggal_upload' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($gallery) {
            if (empty($gallery->created_at)) {
                $gallery->created_at = now();
            }
        });
    }
}