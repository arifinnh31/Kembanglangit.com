<?php

namespace App\Http\Controllers;

use App\Models\Potensi;
use Illuminate\Http\Request;

class PotensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $potensis = Potensi::latest()->get();

        return view('pages.potensi.index', compact('potensis'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Potensi $potensi)
    {
        $potensiLainnya = Potensi::where('id', '!=', $potensi->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('pages.potensi.show', compact('potensi', 'potensiLainnya'));
    }
}
