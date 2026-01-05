<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ArtikelController extends Controller
{
    /**
     * Menampilkan halaman daftar semua artikel.
     */
    public function index()
    {
        $artikels = Artikel::latest()->get();
        return view('admin.artikel.index', compact('artikels'));
    }

    /**
     * Menampilkan form untuk membuat artikel baru.
     */
    public function create()
    {
        return view('admin.artikel.create');
    }

    /**
     * Menyimpan artikel baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255|unique:artikels,judul',
            'kutipan' => 'required|string|max:255',
            'isi_lengkap' => 'required|string',
            'penulis' => 'nullable|string|max:255',
            'images' => 'nullable|array|max:20',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        if (empty($validated['penulis'])) {
            $validated['penulis'] = 'Admin Desa';
        }

        $artikel = Artikel::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imagefile) {
                $path = $imagefile->store('artikel', 'public');
                $artikel->images()->create(['path_gambar' => $path]);
            }
        }

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel baru berhasil dipublikasikan!');
    }

    /**
     * Menampilkan form untuk mengedit artikel.
     */
    public function edit(Artikel $artikel)
    {
        $artikel->load('images');
        return view('admin.artikel.edit', compact('artikel'));
    }

    /**
     * Memperbarui artikel di database.
     */
    public function update(Request $request, Artikel $artikel)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255', Rule::unique('artikels')->ignore($artikel->id)],
            'kutipan' => 'required|string|max:255',
            'isi_lengkap' => 'required|string',
            'penulis' => 'nullable|string|max:255',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'existing_images' => 'nullable|array',
            'existing_images.*' => 'integer|exists:artikel_images,id',
        ]);

        if (empty($validated['penulis'])) {
            $validated['penulis'] = 'Admin Desa';
        }

        $artikel->update($validated);

        $existingImagesIds = $request->input('existing_images', []);
        foreach ($artikel->images as $image) {
            if (!in_array($image->id, $existingImagesIds)) {
                Storage::disk('public')->delete($image->path_gambar);
                $image->delete();
            }
        }
        if ($request->hasFile('images')) {
            $totalImages = count($existingImagesIds);
            foreach ($request->file('images') as $imagefile) {
                if ($totalImages < 20) {
                    $path = $imagefile->store('artikel', 'public');
                    $artikel->images()->create(['path_gambar' => $path]);
                    $totalImages++;
                } else {
                    break;
                }
            }
        }

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Menghapus artikel dari database.
     */
    public function destroy(Artikel $artikel)
    {
        foreach ($artikel->images as $image) {
            Storage::disk('public')->delete($image->path_gambar);
        }
        $artikel->delete();
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus!');
    }
}
