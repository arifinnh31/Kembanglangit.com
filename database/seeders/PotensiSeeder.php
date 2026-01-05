<?php

namespace Database\Seeders;

use App\Models\Potensi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PotensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Persiapan folder penyimpanan
        $storagePath = 'potensi';
        Storage::disk('public')->deleteDirectory($storagePath);
        Storage::disk('public')->makeDirectory($storagePath);

        // 2. Helper untuk menyalin gambar
        $copyImage = function ($sourceFileName) use ($storagePath) {
            $sourcePath = public_path('assets/img/potensi/' . $sourceFileName);
            $destinationPath = storage_path('app/public/' . $storagePath . '/' . $sourceFileName);
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $destinationPath);
                return $storagePath . '/' . $sourceFileName;
            }
            return null;
        };

        // 3. Hapus data lama untuk memastikan kebersihan
        Schema::disableForeignKeyConstraints();
        Potensi::truncate();
        Schema::enableForeignKeyConstraints();

        // 4. Data Potensi Baru (2 entri)
        $potensiData = [
            [
                'nama' => 'Perkebunan',
                'deskripsi' => '<p>Pertanian adalah jantung kehidupan di Desa Kembanglangit. Hamparan hijau <strong>perkebunan teh</strong> yang masif menjadi pemandangan ikonik sekaligus pilar ekonomi utama, menghasilkan pucuk-pucuk daun pilihan yang diolah secara turun-temurun.</p><p>Seiring berjalannya waktu, potensi desa terus berkembang dengan adanya <strong>perkebunan kopi</strong> robusta yang memiliki aroma khas dataran tinggi. Tak ketinggalan, warga juga mulai mengembangkan <strong>budidaya jamur tiram</strong> dalam skala kecil sebagai sumber pangan lokal dan alternatif ekonomi kreatif. Kombinasi ini menjadikan Kembanglangit sebagai pusat agrowisata yang kaya akan hasil bumi.</p>',
                'gambar' => ['perkebunan-teh.jpg', 'perkebunan-kopi.jpg', 'budidaya-jamur.jpg']
            ],
            [
                'nama' => 'Kebudayaan dan Kesenian',
                'deskripsi' => '<p>Di luar pesona alamnya, denyut nadi Kembanglangit terasa kuat melalui kekayaan seni dan budaya yang terus dilestarikan. Salah satu yang paling unik adalah <strong>Kuntulan</strong>, sebuah akulturasi indah antara seni beladiri pencak silat yang dinamis dengan lantunan shalawat yang menenangkan.</p><p>Selain itu, semangat kebersamaan juga berkobar melalui hentakan enerjik dari kesenian <strong>Kuda Lumping</strong> yang sering tampil dalam perayaan desa. Semangat modern pun tak ketinggalan, diwakili oleh irama penuh semangat dari grup <strong>Drum Band</strong> lokal yang selalu memeriahkan berbagai acara. Kesenian ini adalah jiwa dari komunitas kami, sebuah warisan yang kami banggakan.</p>',
                'gambar' => ['kesenian-kuntulan.jpg']
            ],
        ];

        // 5. Looping dan membuat data
        foreach ($potensiData as $data) {
            $potensi = Potensi::create([
                'nama' => $data['nama'],
                'deskripsi' => $data['deskripsi']
            ]);

            foreach ($data['gambar'] as $namaFile) {
                $pathGambar = $copyImage($namaFile);
                if ($pathGambar) {
                    $potensi->images()->create(['path_gambar' => $pathGambar]);
                }
            }
        }
    }
}
