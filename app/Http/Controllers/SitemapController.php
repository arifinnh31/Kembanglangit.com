<?php

namespace App\Http\Controllers;

use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Potensi;
use App\Models\Wisata;
use App\Models\Produk;
use App\Models\Artikel;

class SitemapController extends Controller
{
    public function generate()
    {
        $sitemap = Sitemap::create()
            ->add(Url::create('/')->setPriority(1.0)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create('/tentang')->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
            ->add(Url::create('/potensi')->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create('/wisata')->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create('/produk')->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create('/galeri')->setPriority(0.7)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
            ->add(Url::create('/artikel')->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY));

        // Tambahkan semua URL detail dari database
        Potensi::all()->each(fn(Potensi $potensi) => $sitemap->add(Url::create("/potensi/{$potensi->slug}")->setPriority(0.9)));
        Wisata::all()->each(fn(Wisata $wisata) => $sitemap->add(Url::create("/wisata/{$wisata->slug}")->setPriority(0.9)));
        Produk::all()->each(fn(Produk $produk) => $sitemap->add(Url::create("/produk/{$produk->slug}")->setPriority(0.9)));
        Artikel::all()->each(fn(Artikel $artikel) => $sitemap->add(Url::create("/artikel/{$artikel->slug}")->setPriority(0.9)));

        return $sitemap;
    }
}
