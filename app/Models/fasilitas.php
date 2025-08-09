<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama',
        'deskripsi',
        'gambar',
        'icon',
        'id_program',
        'urutan',
    ];

    /**
     * Relasi ke tabel program
     */
    public function program()
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program');
    }
}