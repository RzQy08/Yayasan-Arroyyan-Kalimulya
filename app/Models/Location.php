<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'locations';
    protected $fillable = ['id_program', 'address', 'latitude', 'longitude'];

    public function program()
    {
        return $this->belongsTo(Program::class, 'id_program');
    }
}