<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftar extends Model
{
    protected $table = 'register';
    protected $primaryKey = 'id_register';
    protected $fillable = [
        'id_siswa',
        'jenis_pendaftaran',
        'tanggal_masuk',
        'nisn_pindahan',
    ];

    /**
     * Get the siswa associated with the pendaftar.
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    /**
     * Get the program through the siswa relationship.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program')
                    ->via('siswa');
    }
}