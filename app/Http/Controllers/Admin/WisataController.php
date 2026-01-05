<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WisataController extends Controller
{
    /**
     * Menampilkan halaman daftar semua data wisata.
     */
    public function index()
    {
        $wisatas = Wisata::with('images')->latest()->get();
        return view('admin.wisata.index', compact('wisatas'));
    }

    /**
     * Menampilkan form untuk membuat data wisata baru.
     */
    public function create()
    {
        return view('admin.wisata.create');
    }

    /**
     * Menyimpan data wisata baru yang dikirim dari form create.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:wisatas,nama',
            'deskripsi' => 'required|string',
            'images' => 'nullable|array|max:20',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'htm' => 'nullable|integer|min:0',
            'jam_buka' => 'nullable|date_format:H:i',
            'jam_tutup' => 'nullable|date_format:H:i|after_or_equal:jam_buka',
            'lokasi' => 'nullable|string',
            'google_maps' => 'nullable|string',
            'sosial_media' => 'nullable|array'
        ]);
        
        if (isset($validated['sosial_media'])) {
            $validated['sosial_media'] = array_filter($validated['sosial_media'], fn($value) => !is_null($value) && $value !== '');
        }

        $wisata = Wisata::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imagefile) {
                $path = $imagefile->store('wisata', 'public');
                $wisata->images()->create(['path_gambar' => $path]);
            }
        }

        return redirect()->route('admin.wisata.index')->with('success', 'Wisata baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit data wisata.
     */
    public function edit(Wisata $wisata)
    {
        $wisata->load('images');
        return view('admin.wisata.edit', compact('wisata'));
    }

    /**
     * Memperbarui data wisata di database berdasarkan input dari form edit.
     */
    public function update(Request $request, Wisata $wisata)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('wisatas')->ignore($wisata->id)],
            'deskripsi' => 'required|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'existing_images' => 'nullable|array',
            'existing_images.*' => 'integer|exists:wisata_images,id',
            'htm' => 'nullable|integer|min:0',
            'jam_buka' => 'nullable|date_format:H:i',
            'jam_tutup' => 'nullable|date_format:H:i|after_or_equal:jam_buka',
            'lokasi' => 'nullable|string',
            'google_maps' => 'nullable|string',
            'sosial_media' => 'nullable|array'
        ]);
        
        if (isset($validated['sosial_media'])) {
            $validated['sosial_media'] = array_filter($validated['sosial_media'], fn($value) => !is_null($value) && $value !== '');
        }

        $wisata->update($validated);

        $currentImages = $wisata->images;
        $existingImagesIds = $request->input('existing_images', []);

        foreach ($currentImages as $image) {
            if (!in_array($image->id, $existingImagesIds)) {
                Storage::disk('public')->delete($image->path_gambar);
                $image->delete();
            }
        }

        if ($request->hasFile('images')) {
            $currentTotalImages = count($existingImagesIds);
            foreach ($request->file('images') as $imagefile) {
                if ($currentTotalImages < 20) {
                    $path = $imagefile->store('wisata', 'public');
                    $wisata->images()->create(['path_gambar' => $path]);
                    $currentTotalImages++;
                } else {
                    break; 
                }
            }
        }

        return redirect()->route('admin.wisata.index')->with('success', 'Data wisata berhasil diperbarui!');
    }

    /**
     * Menghapus data wisata dari database.
     */
    public function destroy(Wisata $wisata)
    {
        foreach ($wisata->images as $image) {
            Storage::disk('public')->delete($image->path_gambar);
        }

        $wisata->delete();

        return redirect()->route('admin.wisata.index')->with('success', 'Data wisata berhasil dihapus!');
    }
}