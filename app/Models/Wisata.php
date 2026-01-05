<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Wisata extends Model
{
    use HasFactory;

    /**
     * Mass Assignment Whitelist.
     */
    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'htm',
        'jam_buka',
        'jam_tutup',
        'lokasi',
        'google_maps',
        'sosial_media',
    ];

    /**
     * Memberitahu Laravel untuk mengubah kolom ini menjadi array secara otomatis.
     */
    protected $casts = [
        'sosial_media' => 'array',
    ];

    /**
     * Boot the model to automate slug creation.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($wisata) {
            $wisata->slug = Str::slug($wisata->nama);
        });

        static::updating(function ($wisata) {
            if ($wisata->isDirty('nama')) {
                $wisata->slug = Str::slug($wisata->nama);
            }
        });
    }

    /**
     * Relasi: Satu Wisata memiliki banyak Gambar.
     */
    public function images()
    {
        return $this->hasMany(WisataImage::class);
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

    /**
     * Accessor untuk memodifikasi iframe Google Maps.
     */
    public function peta(): Attribute
    {
        return Attribute::make(
            get: function () {
                $iframe = $this->google_maps;
                if (!$iframe) {
                    return null;
                }

                $patternWidth = '/width="(\d+)"/';
                $patternHeight = '/height="(\d+)"/';

                $iframe = preg_replace($patternWidth, 'width="100%"', $iframe);
                $iframe = preg_replace($patternHeight, 'height="300"', $iframe);

                return $iframe;
            },
        );
    }
}
