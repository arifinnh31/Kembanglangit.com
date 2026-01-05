<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Menampilkan halaman daftar semua produk.
     */
    public function index()
    {
        $produks = Produk::with(['images', 'variants'])->latest()->get();

        return view('pages.produk.index', compact('produks'));
    }

    /**
     * Menampilkan halaman detail satu produk.
     */
    public function show(Produk $produk)
    {
        $produk->load(['images', 'variants']);

        $produkLainnya = Produk::where('id', '!=', $produk->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('pages.produk.show', compact('produk', 'produkLainnya'));
    }
}
