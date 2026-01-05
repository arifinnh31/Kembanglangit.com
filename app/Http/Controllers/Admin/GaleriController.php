<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    /**
     * Menampilkan halaman daftar semua foto di galeri.
     */
    public function index()
    {
        $galeris = Galeri::latest()->get();
        return view('admin.galeri.index', compact('galeris'));
    }

    /**
     * Menampilkan form untuk menambah foto baru.
     */
    public function create()
    {
        return view('admin.galeri.create');
    }

    /**
     * Menyimpan foto baru ke database dan storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $path = $request->file('gambar')->store('galeri', 'public');

        $validated['gambar'] = $path;

        Galeri::create($validated);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto baru berhasil ditambahkan ke galeri!');
    }


    /**
     * Menghapus foto dari galeri.
     */
    public function destroy(Galeri $galeri)
    {
        Storage::disk('public')->delete($galeri->gambar);

        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil dihapus dari galeri!');
    }
}
