<?php

namespace Database\Seeders;

use App\Models\Wisata;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class WisataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Persiapan folder penyimpanan
        $storagePath = 'wisata';
        Storage::disk('public')->deleteDirectory($storagePath);
        Storage::disk('public')->makeDirectory($storagePath);

        // 2. Helper untuk menyalin gambar
        $copyImage = function ($sourceFileName) use ($storagePath) {
            $sourcePath = public_path('assets/img/wisata/' . $sourceFileName);
            $destinationPath = storage_path('app/public/' . $storagePath . '/' . $sourceFileName);
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $destinationPath);
                return $storagePath . '/' . $sourceFileName;
            }
            return null;
        };

        // 3. Hapus data lama untuk memastikan kebersihan
        Schema::disableForeignKeyConstraints();
        Wisata::truncate();
        Schema::enableForeignKeyConstraints();

        // 4. Data Wisata
        $wisataData = [
            [
                'nama' => 'Kembanglangit Park',
                'deskripsi' => '<p>Kembanglangit Park adalah destinasi agrowisata unggulan yang menawarkan perpaduan sempurna antara keindahan alam, rekreasi keluarga, dan edukasi. Terletak di tengah hamparan hutan pinus yang asri, tempat ini menjadi pilihan ideal untuk melepaskan penat. Nikmati berbagai wahana menarik seperti jembatan gantung, spot foto Instagramable, area bermain anak, serta kafe dengan pemandangan alam yang memukau.</p>',
                'htm' => 15000,
                'jam_buka' => '09:00:00',
                'jam_tutup' => '16:30:00',
                'lokasi' => 'Jl. Bandar-Batur No.Km 10, RW.7, Kembanglangit, Kec. Blado, Kabupaten Batang, Jawa Tengah 51255',
                'google_maps' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.105913265902!2d109.8173017!3d-7.1137235!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70118adb320ecb%3A0x86976b843575195c!2sKembanglangit%20Park!5e0!3m2!1sid!2sid!4v1753777404940!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
                'sosial_media' => ['whatsapp' => '62881024553395', 'instagram' => 'kembanglangit_park'],
                'gambar' => ['kembanglangit-park-1.jpg', 'kembanglangit-park-2.webp', 'kembanglangit-park-3.jpg']
            ],
            [
                'nama' => 'Forest Kopi',
                'deskripsi' => '<p>Rasakan sensasi menikmati kopi berkualitas di tengah sejuknya hutan pinus Desa Kembanglangit. Forest Kopi menjadi tempat favorit bagi kaum muda dan keluarga untuk bersantai sambil menikmati hidangan lezat dan suasana alam yang tenang, menjadikannya pelarian sempurna dari rutinitas harian.</p>',
                'htm' => null,
                'jam_buka' => '10:00:00',
                'jam_tutup' => '21:00:00',
                'lokasi' => 'Jl. Raya Blado - Bawang, Kembanglangit, Kec. Blado, Kabupaten Batang, Jawa Tengah',
                'google_maps' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.105913265902!2d109.8173017!3d-7.1137235!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70118adb320ecb%3A0x86976b843575195c!2sKembanglangit%20Park!5e0!3m2!1sid!2sid!4v1753777404940!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
                'sosial_media' => ['instagram' => 'forestkopi_'],
                'gambar' => ['forest-kopi.jpg']
            ],
            [
                'nama' => 'Metsa Kopi',
                'deskripsi' => '<p>Metsa Kopi menawarkan pengalaman ngopi yang unik dengan konsep outdoor dan spot-spot jaring (hammock) ikonik yang terpasang di antara pepohonan pinus. Ini adalah tempat yang sempurna untuk bersantai, berfoto, dan menciptakan kenangan tak terlupakan sambil menikmati udara segar Kembanglangit.</p>',
                'htm' => null,
                'jam_buka' => '10:00:00',
                'jam_tutup' => '21:00:00',
                'lokasi' => 'Kembanglangit, Kec. Blado, Kabupaten Batang, Jawa Tengah',
                'google_maps' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.105913265902!2d109.8173017!3d-7.1137235!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70118adb320ecb%3A0x86976b843575195c!2sKembanglangit%20Park!5e0!3m2!1sid!2sid!4v1753777404940!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
                'sosial_media' => ['instagram' => 'metsa_kopi'],
                'gambar' => ['metsa-kopi.jpg']
            ],
        ];

        // 5. Looping dan membuat data
        foreach ($wisataData as $data) {
            $wisata = Wisata::create([
                'nama' => $data['nama'],
                'deskripsi' => $data['deskripsi'],
                'htm' => $data['htm'],
                'jam_buka' => $data['jam_buka'],
                'jam_tutup' => $data['jam_tutup'],
                'lokasi' => $data['lokasi'],
                'google_maps' => $data['google_maps'],
                'sosial_media' => $data['sosial_media'],
            ]);

            foreach ($data['gambar'] as $namaFile) {
                $pathGambar = $copyImage($namaFile);
                if ($pathGambar) {
                    $wisata->images()->create(['path_gambar' => $pathGambar]);
                }
            }
        }
    }
}
