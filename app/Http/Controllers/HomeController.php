<?php

namespace App\Http\Controllers;

use App\Models\Tentang;
use App\Models\Potensi;
use App\Models\Wisata;
use App\Models\Artikel;
use App\Models\Produk;
use App\Models\Galeri;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $tentang = Tentang::first();
        $potensis = Potensi::with('images')->latest()->take(6)->get();
        $wisatas = Wisata::with('images')->latest()->take(6)->get();
        $artikels = Artikel::with('images')->latest()->take(6)->get();
        $produks = Produk::with(['images', 'variants'])->latest()->take(6)->get();
        $galeris = Galeri::latest()->take(6)->get();

        return view('pages.home', compact(
            'tentang',
            'potensis',
            'wisatas',
            'artikels',
            'produks',
            'galeris'
        ));
    }
}
