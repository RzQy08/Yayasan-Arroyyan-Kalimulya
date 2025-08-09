<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonSiswa extends Model
{
    protected $table = 'calon_siswa';
    protected $primaryKey = 'id';
    
    public function register()
    {
        return $this->hasOne(Register::class, 'id_siswa', 'id');
    }
    
    public function gelombang()
    {
        return $this->belongsTo(FormulirGelombang::class, 'id_gelombang', 'id_gelombang');
    }
}