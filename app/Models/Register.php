<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Register extends Model
{
    protected $table = 'register';
    protected $primaryKey = 'id_register';
    
    public function calonSiswa()
    {
        return $this->belongsTo(CalonSiswa::class, 'id_siswa', 'id');
    }
}