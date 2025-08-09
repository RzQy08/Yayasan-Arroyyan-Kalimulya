<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasFactory;

    protected $table = 'program';
    protected $primaryKey = 'id_program';
    protected $fillable = ['nama_program'];

    // Relasi One-to-Many dengan Galeri
    public function galeri()
    {
        return $this->hasMany(Galeri::class, 'id_program', 'id_program');
    }

    protected $casts = [
        // 'status_aktif' => 'boolean', // Not in current DB schema
        // 'kuota_siswa' => 'integer', // Not in current DB schema
    ];

    /**
     * Get the galleries associated with the program.
     */

    /**
     * Get the formulir gelombang associated with the program.
     */
    public function formulirGelombang(): HasMany
    {
        return $this->hasMany(FormulirGelombang::class, 'id_program', 'id_program');
    }

    /**
     * Get the calon siswa through formulir gelombang.
     */
    public function calonSiswa(): HasManyThrough
    {
        return $this->hasManyThrough(
            CalonSiswa::class,
            FormulirGelombang::class,
            'id_program', // Foreign key on formulir_gelombang table
            'id_gelombang', // Foreign key on calon_siswa table
            'id_program', // Local key on program table
            'id_gelombang' // Local key on formulir_gelombang table
        );
    }

    /**
     * Get the siswa associated with the program.
     */
    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'id_program', 'id_program');
    }

    /**
     * Accessor for cover image URL (commented out as cover_image is not in DB schema).
     */
    /*
    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return asset('assets/img/default-program.jpg');
    }
    */

    /**
     * Accessor for slug URL.
     */
    public function getSlugAttribute()
    {
        return Str::slug($this->nama_program);
    }

    /**
     * Scope for active programs (commented out as status_aktif is not in DB schema).
     */
    /*
    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }
    */

    /**
     * Scope for programs with available quota (commented out as kuota_siswa is not in DB schema).
     */
    /*
    public function scopeTersedia($query)
    {
        return $query->aktif()->where('kuota_siswa', '>', 0);
    }
    */

    /**
     * Check if program is popular based on gallery count.
     */
    public function isPopular($threshold = 10)
    {
        return $this->galleries()->count() >= $threshold;
    }

    /**
     * Get the latest galleries.
     */
    public function latestGalleries($limit = 5)
    {
        return $this->galleries()
                   ->orderBy('tanggal_upload', 'desc')
                   ->limit($limit)
                   ->get();
    }

    /**
     * Hook to automatically create slug when saving (commented out as slug is not in DB schema).
     */
    /*
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->slug = Str::slug($model->nama_program);
        });
    }
    */
}