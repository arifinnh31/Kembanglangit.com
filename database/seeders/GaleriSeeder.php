<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class GaleriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Persiapan folder penyimpanan
        $storagePath = 'galeri';
        Storage::disk('public')->deleteDirectory($storagePath);
        Storage::disk('public')->makeDirectory($storagePath);

        // 2. Helper untuk menyalin gambar
        $copyImage = function ($sourceFileName) use ($storagePath) {
            $sourcePath = public_path('assets/img/galeri/' . $sourceFileName);
            $destinationPath = storage_path('app/public/' . $storagePath . '/' . $sourceFileName);
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $destinationPath);
                return $storagePath . '/' . $sourceFileName;
            }
            return null;
        };

        // 3. Hapus data lama untuk memastikan kebersihan
        Galeri::truncate();

        // 4. Data Galeri
        $galeriItems = [
            [
                'judul' => 'Rumah Produksi Teh Sekarlangit',
                'gambar' => 'rumah-produksi-teh-sekarlangit.webp',
            ],
            [
                'judul' => 'Rumah Produksi Teh Sangansimbah',
                'gambar' => 'rumah-produksi-teh-sangan-simbah.webp',
            ],
            [
                'judul' => 'Acara 17 Agustusan Tahun 2025',
                'gambar' => 'acara-17-agustusan-tahun-2025.jpeg',
            ],
            [
                'judul' => 'Turnamen Sepak Bola 2025',
                'gambar' => 'turnamen-sepak-bola-2025.jpg',
            ],
        ];

        // 5. Looping dan membuat data
        foreach ($galeriItems as $item) {
            $pathGambar = $copyImage($item['gambar']);
            if ($pathGambar) {
                Galeri::create([
                    'judul' => $item['judul'],
                    'gambar' => $pathGambar,
                ]);
            }
        }
    }
}
