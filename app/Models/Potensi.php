<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Potensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($potensi) {
            $potensi->slug = Str::slug($potensi->nama);
        });

        static::updating(function ($potensi) {
            if ($potensi->isDirty('nama')) {
                $potensi->slug = Str::slug($potensi->nama);
            }
        });
    }

    public function images()
    {
        return $this->hasMany(PotensiImage::class);
    }

    public function thumbnail(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->images->first()?->path_gambar ?? 'assets/img/placeholder.png'
        );
    }
}
