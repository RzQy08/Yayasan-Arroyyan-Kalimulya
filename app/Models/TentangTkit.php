<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangTkit extends Model
{
    protected $table = 'tentang_tkit';
    protected $primaryKey = 'id';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'urutan',
    ];
}
?>