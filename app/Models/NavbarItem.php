<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavbarItem extends Model
{
    protected $table = 'navbar_items';

    protected $fillable = [
        'parent_id',
        'id_program',
        'title',
        'link',
        'is_dropdown',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_dropdown' => 'boolean',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship to parent menu (for dropdowns)
    public function parent()
    {
        return $this->belongsTo(NavbarItem::class, 'parent_id');
    }

    // Relationship to child menus (for dropdowns)
    public function children()
    {
        return $this->hasMany(NavbarItem::class, 'parent_id')->orderBy('order');
    }

    // Relationship to program
    public function program()
    {
        return $this->belongsTo(Program::class, 'id_program');
    }
}