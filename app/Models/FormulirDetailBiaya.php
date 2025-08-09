<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormulirDetailBiaya extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'formulir_detail_biaya';
    public $timestamps = false;

    protected $fillable = [
        'id_gelombang',
        'nama_biaya',
        'nominal',
        'keterangan',
    ];
    
    public function gelombang(): BelongsTo
    {
        return $this->belongsTo(FormulirGelombang::class, 'id_gelombang', 'id_gelombang');
    }
}