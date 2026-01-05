<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Potensi;
use App\Models\Wisata;
use App\Models\Artikel;
use App\Models\Produk;
use App\Models\Galeri;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahPotensi = Potensi::count();
        $jumlahWisata = Wisata::count();
        $jumlahArtikel = Artikel::count();
        $jumlahProduk = Produk::count();
        $jumlahGaleri = Galeri::count();
        
        return view('admin.dashboard', compact(
            'jumlahPotensi',
            'jumlahWisata',
            'jumlahArtikel',
            'jumlahProduk',
            'jumlahGaleri'
        ));
    }
}