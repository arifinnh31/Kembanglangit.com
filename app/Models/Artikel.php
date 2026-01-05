<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Artikel extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'kutipan',
        'isi_lengkap',
        'penulis',
        'dilihat',
    ];

    /**
     * Boot the model to automate slug creation.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($artikel) {
            $artikel->slug = Str::slug($artikel->judul);
        });
        
        static::updating(function ($artikel) {
            if ($artikel->isDirty('judul')) {
                $artikel->slug = Str::slug($artikel->judul);
            }
        });
    }

    /**
     * Relasi: Satu Artikel memiliki banyak Gambar.
     */
    public function images()
    {
        return $this->hasMany(ArtikelImage::class);
    }

    /**
     * Accessor untuk mendapatkan gambar thumbnail.
     */
    public function thumbnail(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->images->first()?->path_gambar ?? 'assets/img/placeholder.png'
        );
    }
}
