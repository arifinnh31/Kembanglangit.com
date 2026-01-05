<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'pemilik',
        'kategori',
        'deskripsi_singkat',
        'kontak_marketplace',
    ];

    protected $casts = [
        'kontak_marketplace' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($produk) => $produk->slug = Str::slug($produk->nama));
        static::updating(fn($produk) => $produk->isDirty('nama') ? $produk->slug = Str::slug($produk->nama) : null);
    }

    /**
     * Relasi: Satu Produk memiliki banyak Varian. (Tetap)
     */
    public function variants()
    {
        return $this->hasMany(ProdukVariant::class);
    }

    /**
     * Relasi: Satu Produk memiliki banyak Gambar.
     */
    public function images()
    {
        return $this->hasMany(ProdukImage::class);
    }

    /**
     * Mengambil gambar pertama dari relasi 'images' milik produk ini.
     */
    public function thumbnail(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->images->first()?->path_gambar ?? 'assets/img/placeholder.png'
        );
    }
}
