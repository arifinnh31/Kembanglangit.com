<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PotensiImage extends Model
{
    use HasFactory;

    /**
     * Mass Assignment Whitelist.
     */
    protected $fillable = [
        'potensi_id',
        'path_gambar',
    ];

    /**
     * Mendefinisikan relasi balik: Gambar ini dimiliki oleh satu Potensi.
     */
    public function potensi()
    {
        return $this->belongsTo(Potensi::class);
    }
}
