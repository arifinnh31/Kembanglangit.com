<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'produk_id',
        'nama_varian',
        'harga',
    ];

    /**
     * Relasi balik: Varian ini dimiliki oleh satu Produk.
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
