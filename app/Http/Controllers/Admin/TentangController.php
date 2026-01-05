<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tentang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TentangController extends Controller
{
    public function edit()
    {
        $tentang = Tentang::firstOrCreate(['id' => 1]);

        return view('admin.tentang.edit', compact('tentang'));
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'deskripsi' => 'required|string',
            'path_gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $tentang = Tentang::find(1);

        if ($request->hasFile('path_gambar')) {
            if ($tentang->path_gambar) {
                Storage::disk('public')->delete($tentang->path_gambar);
            }
            $path = $request->file('path_gambar')->store('tentang', 'public');
            $validatedData['path_gambar'] = $path;
        }

        $tentang->update($validatedData);

        return redirect()->route('admin.tentang.edit')->with('success', 'Data halaman Tentang berhasil diperbarui!');
    }
}
