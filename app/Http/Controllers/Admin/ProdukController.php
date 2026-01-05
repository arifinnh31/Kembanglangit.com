<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\ProdukVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    /**
     * Menampilkan halaman daftar semua produk.
     */
    public function index()
    {
        $produks = Produk::with(['images', 'variants'])->latest()->get();
        return view('admin.produk.index', compact('produks'));
    }

    /**
     * Menampilkan form untuk membuat produk baru.
     */
    public function create()
    {
        return view('admin.produk.create');
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:produks,nama',
            'pemilik' => 'nullable|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'kontak_marketplace' => 'nullable|array',
            'images' => 'nullable|array|max:20',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'variants' => 'required|array|min:1',
            'variants.*.nama_varian' => 'required|string|max:255',
            'variants.*.harga' => 'required|integer|min:0',
        ]);

        if (isset($validated['kontak_marketplace'])) {
            $validated['kontak_marketplace'] = array_filter($validated['kontak_marketplace'], fn($value) => !is_null($value) && $value !== '');
        }

        $produk = Produk::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imagefile) {
                $path = $imagefile->store('produk', 'public');
                $produk->images()->create(['path_gambar' => $path]);
            }
        }

        if (isset($validated['variants'])) {
            $produk->variants()->createMany($validated['variants']);
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }


    /**
     * Menampilkan form untuk mengedit produk.
     */
    public function edit(Produk $produk)
    {
        $produk->load(['images', 'variants']);
        return view('admin.produk.edit', compact('produk'));
    }

    /**
     * Memperbarui produk di database.
     */
    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('produks')->ignore($produk->id)],
            'pemilik' => 'nullable|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'kontak_marketplace' => 'nullable|array',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'existing_images' => 'nullable|array',
            'existing_images.*' => 'integer|exists:produk_images,id',
            'variants' => 'required|array|min:1',
            'variants.*.id' => 'nullable|integer|exists:produk_variants,id',
            'variants.*.nama_varian' => 'required|string|max:255',
            'variants.*.harga' => 'required|integer|min:0',
        ]);

        if (isset($validated['kontak_marketplace'])) {
            $validated['kontak_marketplace'] = array_filter($validated['kontak_marketplace']);
        }

        $produk->update($validated);

        $this->handleImageUpdates($request, $produk);

        $this->handleVariantUpdates($request, $produk);

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk dari database.
     */
    public function destroy(Produk $produk)
    {
        foreach ($produk->images as $image) {
            Storage::disk('public')->delete($image->path_gambar);
        }
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil dihapus!');
    }

    /**
     * Helper function untuk mengelola update gambar.
     */
    private function handleImageUpdates(Request $request, Produk $produk)
    {
        $existingImagesIds = $request->input('existing_images', []);

        // Hapus gambar lama yang tidak ada di daftar
        foreach ($produk->images as $image) {
            if (!in_array($image->id, $existingImagesIds)) {
                Storage::disk('public')->delete($image->path_gambar);
                $image->delete();
            }
        }

        // Tambah gambar baru jika ada
        if ($request->hasFile('images')) {
            $totalImages = count($existingImagesIds);
            foreach ($request->file('images') as $imagefile) {
                if ($totalImages < 20) {
                    $path = $imagefile->store('produk', 'public');
                    $produk->images()->create(['path_gambar' => $path]);
                    $totalImages++;
                } else {
                    break;
                }
            }
        }
    }

    /**
     * Helper function untuk mengelola update varian.
     */
    private function handleVariantUpdates(Request $request, Produk $produk)
    {
        $submittedVariants = $request->input('variants', []);
        $submittedVariantIds = [];

        foreach ($submittedVariants as $variantData) {
            // Jika varian sudah ada (memiliki ID), update.
            if (!empty($variantData['id'])) {
                $variant = ProdukVariant::find($variantData['id']);
                if ($variant) {
                    $variant->update([
                        'nama_varian' => $variantData['nama_varian'],
                        'harga' => $variantData['harga']
                    ]);
                    $submittedVariantIds[] = $variant->id;
                }
            }
            // Jika varian baru (tidak memiliki ID), buat.
            else {
                $newVariant = $produk->variants()->create([
                    'nama_varian' => $variantData['nama_varian'],
                    'harga' => $variantData['harga']
                ]);
                $submittedVariantIds[] = $newVariant->id;
            }
        }

        // Hapus varian lama yang tidak ada dalam data yang dikirim
        $produk->variants()->whereNotIn('id', $submittedVariantIds)->delete();
    }
}
