<?php

namespace Database\Seeders;

use App\Models\Tentang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class TentangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Persiapan folder penyimpanan
        $storagePath = 'tentang';
        Storage::disk('public')->deleteDirectory($storagePath);
        Storage::disk('public')->makeDirectory($storagePath);

        // 2. Definisi nama file gambar dan deskripsi
        $gambarFileName = 'gapura.png';
        $deskripsiKonten = '<p class="lead">Terletak di pelukan sejuk dataran tinggi Kecamatan Blado, Kabupaten Batang, Desa Kembanglangit adalah sebuah kanvas alam di mana tradisi dan inovasi bertumbuh serasi. Dianugerahi tanah vulkanik yang subur dan udara pegunungan yang murni, desa kami menjadi rumah bagi perkebunan teh dan kopi berkualitas yang menjadi nadi perekonomian serta kebanggaan warga.</p><p>Lebih dari sekadar hamparan hijau, Kembanglangit adalah tentang kehangatan warganya. Di sini, semangat gotong royong dan kearifan lokal diwariskan dari generasi ke generasi, menciptakan komunitas yang tangguh, kreatif, dan selalu terbuka terhadap hal baru. Sejarah desa kami tertanam dalam setiap jengkal tanah, dari cerita para leluhur hingga semangat para pemuda yang kini membangun masa depan.</p><p>Melalui website ini, kami mengundang Anda untuk tidak hanya melihat, tetapi juga merasakan langsung pesona Kembanglangit. Jelajahi setiap potensi, nikmati setiap destinasi, dan cicipi setiap produk yang lahir dari tanah dan hati kami. Selamat datang, dan mari temukan kisah di balik keindahan Desa Kembanglangit.</p>';

        // 3. Salin gambar dari public/assets ke storage
        $sumberGambar = public_path('assets/img/tentang/' . $gambarFileName);
        $tujuanGambar = storage_path('app/public/' . $storagePath . '/' . $gambarFileName);

        if (File::exists($sumberGambar)) {
            File::copy($sumberGambar, $tujuanGambar);
        }

        // 4. Buat record di database
        // Gunakan updateOrCreate untuk memastikan hanya ada satu baris data Tentang
        Tentang::updateOrCreate(
            ['id' => 1], // Kondisi pencarian
            [
                'deskripsi' => $deskripsiKonten,
                'path_gambar' => $storagePath . '/' . $gambarFileName
            ]
        );
    }
}
