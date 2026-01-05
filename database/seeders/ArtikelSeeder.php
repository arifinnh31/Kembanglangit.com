<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class ArtikelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Persiapan folder penyimpanan
        $storagePath = 'artikel';
        Storage::disk('public')->deleteDirectory($storagePath);
        Storage::disk('public')->makeDirectory($storagePath);

        // 2. Helper untuk menyalin gambar
        $copyImage = function ($sourceFileName) use ($storagePath) {
            $sourcePath = public_path('assets/img/berita/' . $sourceFileName);
            $destinationPath = storage_path('app/public/' . $storagePath . '/' . $sourceFileName);
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $destinationPath);
                return $storagePath . '/' . $sourceFileName;
            }
            return null;
        };

        // 3. Hapus data lama untuk memastikan kebersihan
        Schema::disableForeignKeyConstraints();
        Artikel::truncate();
        Schema::enableForeignKeyConstraints();

        // 4. Data Artikel
        $artikelData = [
            [
                'judul' => 'KKN IDBU TIM 89 UNDIP Resmi Dimulai di Desa Kembanglangit',
                'kutipan' => 'Mahasiswa Universitas Diponegoro memulai program Kuliah Kerja Nyata dengan fokus pada pemberdayaan ekonomi dan digitalisasi...',
                'isi_lengkap' => '<p><strong>KEMBANGLANGIT</strong> - Mahasiswa Universitas Diponegoro yang tergabung dalam Tim 89 Kuliah Kerja Nyata (KKN) IDBU secara resmi memulai program pengabdian masyarakat di Desa Kembanglangit, Kecamatan Blado, Kabupaten Batang. Acara penerjunan yang berlangsung di balai desa ini dihadiri oleh perangkat desa, tokoh masyarakat, dan perwakilan warga.</p><p>Dengan mengusung tema "Pemberdayaan Ekonomi Berkelanjutan," tim KKN ini akan berfokus pada digitalisasi dan pengembangan produk unggulan lokal, terutama teh dan kopi, yang menjadi tulang punggung perekonomian desa.</p>',
                'penulis' => 'TIM 89 IDBU UNDIP 2025',
                'gambar' => ['team.jpg']
            ],
            [
                'judul' => 'Inovasi Mahasiswa KKN: Minyak Jelantah Diubah Jadi Lilin Aromaterapi',
                'kutipan' => 'Ibu-ibu PKK Desa Kembanglangit antusias mengikuti pelatihan pembuatan lilin aromaterapi dari limbah minyak jelantah...',
                'isi_lengkap' => '<p>Sebagai bagian dari program kerja monodisiplin, mahasiswa KKN memberikan pelatihan kepada ibu-ibu PKK Desa Kembanglangit untuk mengolah limbah minyak jelantah menjadi produk bernilai ekonomi, yaitu lilin aromaterapi. Kegiatan ini bertujuan untuk mengurangi limbah rumah tangga sekaligus membuka peluang usaha baru bagi warga.</p>',
                'penulis' => 'Hanun H.K, Arifin N.H',
                'gambar' => ['team.jpg']
            ],
            [
                'judul' => 'Website Resmi Desa Kembanglangit Diluncurkan, Siap Go Digital',
                'kutipan' => 'Sebagai bagian dari program kerja, tim KKN Informatika berhasil meluncurkan website Desa untuk meningkatkan promosi potensi lokal...',
                'isi_lengkap' => '<p>Dalam rangka meningkatkan visibilitas dan branding Desa Kembanglangit di dunia digital, website resmi desa telah berhasil diluncurkan. Website ini dikembangkan oleh mahasiswa KKN dari jurusan Informatika sebagai program kerja multidisiplin untuk mempromosikan seluruh potensi, wisata, produk, dan kegiatan desa kepada khalayak yang lebih luas.</p>',
                'penulis' => 'Admin KKN',
                'gambar' => ['team.jpg']
            ],
        ];

        // 5. Looping dan membuat data
        foreach ($artikelData as $data) {
            $artikel = Artikel::create([
                'judul' => $data['judul'],
                'kutipan' => $data['kutipan'],
                'isi_lengkap' => $data['isi_lengkap'],
                'penulis' => $data['penulis'],
            ]);

            foreach ($data['gambar'] as $namaFile) {
                $pathGambar = $copyImage($namaFile);
                if ($pathGambar) {
                    $artikel->images()->create(['path_gambar' => $pathGambar]);
                }
            }
        }
    }
}
