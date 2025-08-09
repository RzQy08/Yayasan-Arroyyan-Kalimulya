<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Navbar extends Model
{
    protected $table = 'navbar';

    protected $fillable = [
        'brand_title',
        'brand_subtitle',
        'brand_logo',
        'ppdb_button_active',
        'ppdb_button_text',
        'ppdb_button_link',
    ];

    protected $casts = [
        'ppdb_button_active' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Accessor to get the full URL of the brand logo
    public function getBrandLogoUrlAttribute()
    {
        return $this->brand_logo ? asset($this->brand_logo) : null;
    }

    // Delete the logo file when updating or deleting
    public function deleteLogo()
    {
        if ($this->brand_logo && Storage::disk('public')->exists($this->brand_logo)) {
            Storage::disk('public')->delete($this->brand_logo);
        }
    }
}