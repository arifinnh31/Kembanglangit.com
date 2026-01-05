<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    /**
     * Menampilkan halaman daftar semua artikel.
     */
    public function index()
    {
        $artikels = Artikel::with('images')->latest()->get();
        
        return view('pages.artikel.index', compact('artikels'));
    }

    /**
     * Menampilkan halaman detail satu artikel.
     */
    public function show(Artikel $artikel)
    {
        $viewedArticles = session()->get('viewed_articles', []);

        if (!in_array($artikel->id, $viewedArticles)) {

            $artikel->increment('dilihat');

            session()->push('viewed_articles', $artikel->id);
        }

        $artikel->load('images');

        $artikelLainnya = Artikel::where('id', '!=', $artikel->id)
            ->inRandomOrder()
            ->take(6)
            ->get();

        return view('pages.artikel.show', compact('artikel', 'artikelLainnya'));
    }
}
