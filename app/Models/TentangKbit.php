<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangKbit extends Model
{
    protected $table = 'tentang_kbit';
    protected $primaryKey = 'id';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'urutan',
    ];
}
?>