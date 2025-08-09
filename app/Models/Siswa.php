<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    protected $fillable = [
        'id_program',
        'nomor_pendaftaran',
        'tahun_ajaran',
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'nisn',
        'asal_sekolah',
        'nik',
        'no_kk',
        'no_reg_akte',
        'kewarganegaraan',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'anak_ke',
        'jumlah_saudara',
        'status_keluarga',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'anak_ke' => 'integer',
        'jumlah_saudara' => 'integer',
    ];

    /**
     * Get the program associated with the siswa.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program');
    }

    /**
     * Get the registration record associated with the siswa.
     */
    public function pendaftar(): HasOne
    {
        return $this->hasOne(Pendaftar::class, 'id_siswa', 'id_siswa');
    }

    /**
     * Get the parents associated with the siswa.
     */
    public function orangTua(): HasMany
    {
        return $this->hasMany(OrangTua::class, 'id_siswa', 'id_siswa');
    }

    /**
     * Get the periodic data associated with the siswa.
     */
    public function dataPeriodik(): HasOne
    {
        return $this->hasOne(DataPeriodik::class, 'id_siswa', 'id_siswa');
    }
}