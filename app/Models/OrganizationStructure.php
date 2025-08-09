<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationStructure extends Model
{
    use HasFactory;

    protected $table = 'organization_structure';

    protected $fillable = [
        'position',
        'name',
        'description',
        'badge_label',
        'badge_color',
        'signature_text',
        'card_type',
        'order',
    ];
}