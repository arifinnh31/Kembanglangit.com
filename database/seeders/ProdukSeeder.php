<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Persiapan folder penyimpanan
        $storagePath = 'produk';
        Storage::disk('public')->deleteDirectory($storagePath);
        Storage::disk('public')->makeDirectory($storagePath);

        // 2. Helper untuk menyalin gambar
        $copyImage = function ($sourceFileName) use ($storagePath) {
            $sourcePath = public_path('assets/img/produk/' . $sourceFileName);
            $destinationPath = storage_path('app/public/' . $storagePath . '/' . $sourceFileName);
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $destinationPath);
                return $storagePath . '/' . $sourceFileName;
            }
            return null;
        };

        // 3. Hapus data lama untuk memastikan kebersihan
        Schema::disableForeignKeyConstraints();
        Produk::truncate();
        Schema::enableForeignKeyConstraints();

        // 4. Data Produk
        $produkData = [
            [
                'nama' => 'Teh Sekar Langit',
                'pemilik' => 'Mbah Kasmoeri',
                'kategori' => 'Minuman',
                'deskripsi_singkat' => 'Teh premium yang dipetik dari pucuk daun pilihan di perkebunan Kembanglangit. Diolah dengan metode tradisional untuk cita rasa yang otentik dan menyegarkan.',
                'kontak_marketplace' => ['whatsapp' => '6281270218200', 'shopee' => 'https://shopee.co.id/namatokoshopee'],
                'variants' => [
                    ['nama_varian' => 'Teh Hijau', 'harga' => 25000],
                    ['nama_varian' => 'Teh Hitam', 'harga' => 27500],
                    ['nama_varian' => 'Teh Putih', 'harga' => 28000],
                ],
                'gambar' => ['teh-sekar-langit.jpg']
            ],
            [
                'nama' => 'Teh Sangan Simbah',
                'pemilik' => 'Kelompok Tani Lokal',
                'kategori' => 'Minuman',
                'deskripsi_singkat' => 'Teh tubruk tradisional yang diolah dengan cara disangrai (sangan), menghasilkan aroma wangi yang khas dan menenangkan.',
                'kontak_marketplace' => ['whatsapp' => '6281270218200'],
                'variants' => [
                    ['nama_varian' => 'Original', 'harga' => 20000]
                ],
                'gambar' => ['teh-sangan-simbah.jpeg']
            ],
            [
                'nama' => 'Kopi Robusta Kembanglangit',
                'pemilik' => 'UMKM Kopi Desa',
                'kategori' => 'Minuman',
                'deskripsi_singkat' => 'Biji kopi robusta pilihan dari perkebunan Kembanglangit, diproses secara alami untuk mengeluarkan cita rasa yang kuat dan mantap.',
                'kontak_marketplace' => ['whatsapp' => '6281270218200', 'shopee' => 'https://shopee.co.id/namatokokopi'],
                'variants' => [
                    ['nama_varian' => 'Biji Sangrai (250g)', 'harga' => 30000],
                    ['nama_varian' => 'Bubuk Halus (250g)', 'harga' => 32000]
                ],
                'gambar' => ['kopi-robusta-kembanglangit.jpg']
            ],
        ];

        // 5. Looping dan membuat data
        foreach ($produkData as $data) {
            $produk = Produk::create([
                'nama' => $data['nama'],
                'pemilik' => $data['pemilik'],
                'kategori' => $data['kategori'],
                'deskripsi_singkat' => $data['deskripsi_singkat'],
                'kontak_marketplace' => $data['kontak_marketplace'],
            ]);

            // Tambahkan varian-varian
            $produk->variants()->createMany($data['variants']);

            // Tambahkan gambar-gambar
            foreach ($data['gambar'] as $namaFile) {
                $pathGambar = $copyImage($namaFile);
                if ($pathGambar) {
                    $produk->images()->create(['path_gambar' => $pathGambar]);
                }
            }
        }
    }
}
