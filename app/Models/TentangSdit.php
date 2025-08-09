<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangSdit extends Model
{
    protected $table = 'tentang_sdit';
    protected $primaryKey = 'id';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'urutan',
    ];
}
?>
