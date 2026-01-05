<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    /**
     * Menampilkan halaman daftar semua wisata.
     */
    public function index()
    {
        $wisatas = Wisata::with('images')->latest()->get();
        
        return view('pages.wisata.index', compact('wisatas'));
    }

    /**
     * Menampilkan halaman detail satu wisata.
     */
    public function show(Wisata $wisata)
    {
        $wisata->load('images');

        $wisataLainnya = Wisata::where('id', '!=', $wisata->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('pages.wisata.show', compact('wisata', 'wisataLainnya'));
    }
}
