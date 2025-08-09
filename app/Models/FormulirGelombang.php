<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormulirGelombang extends Model
{
    protected $primaryKey = 'id_gelombang';
    protected $table = 'formulir_gelombang';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_program',
        'gelombang',
        'harga_formulir',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    /**
     * Get the program that owns the gelombang.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program');
    }

    /**
     * Get all detail biaya for the gelombang.
     */
    public function detailBiaya(): HasMany
    {
        return $this->hasMany(FormulirDetailBiaya::class, 'id_gelombang', 'id_gelombang');
    }

    /**
     * Get all calon siswa for the gelombang.
     */
    public function calonSiswa(): HasMany
    {
        return $this->hasMany(CalonSiswa::class, 'id_gelombang');
    }
}