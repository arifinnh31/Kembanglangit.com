<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Potensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PotensiController extends Controller
{
    public function index()
    {
        $potensis = Potensi::with('images')->latest()->get();
        return view('admin.potensi.index', compact('potensis'));
    }

    public function create()
    {
        return view('admin.potensi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:potensis,nama',
            'deskripsi' => 'required|string',
            'images' => 'nullable|array|max:20',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240'
        ]);

        $potensi = Potensi::create([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imagefile) {
                $path = $imagefile->store('potensi', 'public');
                $potensi->images()->create(['path_gambar' => $path]);
            }
        }

        return redirect()->route('admin.potensi.index')->with('success', 'Potensi baru berhasil ditambahkan!');
    }

    public function edit(Potensi $potensi)
    {
        $potensi->load('images');
        return view('admin.potensi.edit', compact('potensi'));
    }

    public function update(Request $request, Potensi $potensi)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255|unique:potensis,nama,' . $potensi->id,
            'deskripsi' => 'required|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'existing_images' => 'nullable|array',
            'existing_images.*' => 'integer|exists:potensi_images,id'
        ]);

        $potensi->update([
            'nama' => $validatedData['nama'],
            'deskripsi' => $validatedData['deskripsi']
        ]);

        $currentImages = $potensi->images;
        $existingImagesIds = $request->input('existing_images', []);

        foreach ($currentImages as $image) {
            if (!in_array($image->id, $existingImagesIds)) {
                Storage::disk('public')->delete($image->path_gambar);
                $image->delete();
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imagefile) {
                if ($potensi->images()->count() < 20) {
                    $path = $imagefile->store('potensi', 'public');
                    $potensi->images()->create(['path_gambar' => $path]);
                } else {
                    break;
                }
            }
        }

        return redirect()->route('admin.potensi.index')->with('success', 'Data potensi berhasil diperbarui!');
    }

    public function destroy(Potensi $potensi)
    {
        foreach ($potensi->images as $image) {
            Storage::disk('public')->delete($image->path_gambar);
        }

        $potensi->delete();

        return redirect()->route('admin.potensi.index')->with('success', 'Data potensi berhasil dihapus!');
    }
}
