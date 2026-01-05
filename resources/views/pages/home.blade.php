@extends('layouts.app')

@section('body-class', 'index-page')

@section('content')
    <main class="main">
        <!-- Hero Section -->
        <section id="hero" class="hero section">

            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="hero-content" data-aos="fade-up">
                            <h1 data-aos="fade-up" data-aos-delay="100">Selamat Datang<br>di <span>Desa Kembanglangit</span>
                            </h1>
                        </div>
                    </div>
                </div>
            </div>

        </section><!-- /Hero Section -->

        <!-- Tentang Section -->
        <section id="tentang" class="tentang section">

            <!-- Section Title -->
            <div class="container section-title mt-5" data-aos="fade-up">
                <h2>Tentang Desa</h2>
                <p>Kenali lebih dekat pesona Kembanglangit, sebuah desa di dataran tinggi yang memadukan keasrian alam,
                    kehangatan warganya, dan semangat untuk terus bertumbuh.</p>
            </div><!-- End Section Title -->

            <div class="container">

                @if (isset($tentang->deskripsi) && isset($tentang->path_gambar))
                    <div class="row align-items-center">

                        <!-- Image Column -->
                        <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
                            <div class="tentang-image">
                                <img src="{{ asset('storage/' . $tentang->path_gambar) }}" alt="Gambar Desa Kembanglangit"
                                    class="img-fluid">
                            </div>
                        </div>

                        <!-- Content Column -->
                        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                            <div class="content">
                                <h2>Desa Kembanglangit</h2>

                                <p class="lead">
                                    {{ Str::limit(strip_tags($tentang->deskripsi), 250) }}
                                </p>

                                <div class="cta-wrapper">
                                    <a href="{{ route('tentang') }}" class="btn-cta">
                                        <span>Lihat Lebih Lengkap</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                @else
                @endif

            </div>

        </section><!-- /Tentang Section -->

        <!-- Potensi Section -->
        <section id="potensi" class="potensi section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Potensi Desa</h2>
                <p>Dianugerahi tanah subur dan udara sejuk, Kembanglangit menyimpan kekayaan alam luar biasa yang menjadi
                    fondasi utama bagi agrowisata dan produk unggulan desa.</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                @if ($potensis->isNotEmpty())
                    <div class="potensi-slider swiper init-swiper">
                        <script type="application/json" class="swiper-config">
                            {
                                "loop": true,
                                "speed": 600,
                                "autoplay": {
                                    "delay": 4000
                                },
                                "slidesPerView": 1,
                                "spaceBetween": 30,
                                "navigation": {
                                    "nextEl": ".swiper-button-next",
                                    "prevEl": ".swiper-button-prev"
                                },
                                "breakpoints": {
                                    "768": { "slidesPerView": 2 },
                                    "1200": { "slidesPerView": 3 }
                                }
                            }
                        </script>

                        <div class="swiper-wrapper">
                            @foreach ($potensis as $potensi)
                                <div class="swiper-slide">
                                    <a href="{{ route('potensi.show', $potensi->slug) }}" class="potensi-item">
                                        <div class="potensi-image">
                                            <img src="{{ asset('storage/' . $potensi->thumbnail) }}"
                                                alt="{{ $potensi->nama }}">
                                        </div>
                                        <div class="potensi-caption">
                                            <h5>{{ $potensi->nama }}</h5>
                                        </div>
                                    </a>
                                </div><!-- End Potensi Slide -->
                            @endforeach
                        </div>

                        <div class="swiper-navigation">
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        </div>
                    </div>
                @else
                @endif

                <div class="text-end mt-4">
                    <a href="{{ route('potensi.index') }}" class="">
                        <span>Lihat Lebih Banyak </span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>

        </section><!-- /Potensi Section -->

        <!-- Wisata Section -->
        <section id="wisata" class="wisata section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Wisata Desa</h2>
                Lepaskan penat dan temukan ketenangan di tengah destinasi alam kami. Dari hamparan hijau perkebunan hingga
                tempat bersantai yang unik, setiap sudut Kembanglangit menawarkan pengalaman tak terlupakan.
            </div><!-- End Section Title -->

            <div class="container mt-3" data-aos="fade-up" data-aos-delay="100">

                @if ($wisatas->isNotEmpty())
                    <div class="wisata-showcase-slider swiper init-swiper">
                        <script type="application/json" class="swiper-config">
                            {
                                "loop": true, "speed": 600, "autoplay": { "delay": 4000 },
                                "effect": "creative",
                                "creativeEffect": {
                                    "prev": { "shadow": false, "translate": ["-120%", 0, -500] },
                                    "next": { "shadow": false, "translate": ["120%", 0, -500] }
                                },
                                "slidesPerView": 1,
                                "navigation": { "nextEl": ".swiper-button-next", "prevEl": ".swiper-button-prev" }
                            }
                        </script>

                        <div class="swiper-wrapper">
                            @foreach ($wisatas as $wisata)
                                <div class="swiper-slide">
                                    <a href="{{ route('wisata.show', $wisata->slug) }}" class="wisata-showcase-item">
                                        <img src="{{ asset('storage/' . $wisata->thumbnail) }}" alt="{{ $wisata->nama }}"
                                            class="img-fluid">
                                        <div class="wisata-caption">
                                            <h3>{{ $wisata->nama }}</h3>
                                        </div>
                                    </a>
                                </div><!-- End Wisata Slide -->
                            @endforeach
                        </div>

                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                @else
                @endif

                <div class="text-end mt-5">
                    <a href="{{ route('wisata.index') }}" class="">
                        <span>Lihat Lebih Banyak </span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>

        </section><!-- /Wisata Section -->

        <!-- Artikel Section -->
        <section id="berita" class="berita section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Artikel Terbaru</h2>
                <p>Ikuti denyut kehidupan desa melalui kabar terbaru, cerita inspiratif, dan informasi seputar kegiatan
                    masyarakat serta perkembangan terkini di Kembanglangit.</p>
            </div><!-- End Section Title -->

            <div class="container">
                @if ($artikels->isNotEmpty())
                    <div class="row gy-4">

                        @foreach ($artikels as $artikel)
                            <div class="col-xl-4 col-md-6" data-aos="fade-up"
                                data-aos-delay="{{ $loop->iteration * 100 }}">
                                <a href="{{ route('artikel.show', $artikel->slug) }}" class="berita-card">
                                    <div class="berita-image">
                                        <img src="{{ asset('storage/' . $artikel->thumbnail) }}"
                                            alt="{{ $artikel->judul }}" class="img-fluid">
                                    </div>
                                    <div class="berita-content">
                                        <h3 class="berita-title">{{ $artikel->judul }}</h3>
                                        <p class="berita-excerpt">{{ $artikel->kutipan }}</p>
                                        <div class="berita-meta">
                                            <div class="meta-left">
                                                <span><i class="bi bi-person"></i> {{ $artikel->penulis }}</span>
                                                <span><i class="bi bi-eye"></i> {{ $artikel->dilihat }} Dilihat</span>
                                            </div>
                                            <div class="meta-right">
                                                <span>{{ $artikel->created_at->translatedFormat('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div><!-- End Artikel Item -->
                        @endforeach

                    </div><!-- End Row -->
                @else
                @endif

                <div class="text-end mt-5" data-aos="fade-up">
                    <a href="{{ route('artikel.index') }}" class="">
                        <span>Lihat Semua Artikel </span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>

        </section><!-- /Artikel Section -->

        <!-- Produk Section -->
        <section id="produk" class="produk section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Produk Unggulan</h2>
                <p>Cicipi cita rasa otentik Kembanglangit. Setiap produk adalah hasil karya tulus dari tangan-tangan
                    terampil warga lokal, diolah dari kekayaan alam terbaik desa kami.</p>
            </div><!-- End Section Title -->

            <div class="container">
                @if ($produks->isNotEmpty())
                    <div class="row gy-4">

                        @foreach ($produks as $produk)
                            <div class="col-xl-4 col-md-6" data-aos="fade-up"
                                data-aos-delay="{{ $loop->iteration * 100 }}">
                                <a href="{{ route('produk.show', $produk->slug) }}" class="produk-card">
                                    <div class="produk-image">
                                        <img src="{{ asset('storage/' . $produk->thumbnail) }}"
                                            alt="{{ $produk->nama }}" class="img-fluid">
                                    </div>
                                    <div class="produk-info">
                                        <h4 class="produk-title">{{ $produk->nama }}</h4>

                                        @if ($produk->variants->isNotEmpty())
                                            <span class="produk-price">
                                                @if ($produk->variants->count() > 1)
                                                    Mulai dari Rp
                                                    {{ number_format($produk->variants->min('harga'), 0, ',', '.') }}
                                                @else
                                                    Rp {{ number_format($produk->variants->first()->harga, 0, ',', '.') }}
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            </div><!-- End Produk Item -->
                        @endforeach

                    </div><!-- End Row -->
                @else
                @endif

                <div class="text-end mt-5" data-aos="fade-up">
                    <a href="{{ route('produk.index') }}" class="">
                        <span>Lihat Semua Produk </span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>

        </section><!-- /Produk Section -->

        <!-- Galeri Section -->
        <section id="galeri" class="galeri section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Galeri Desa</h2>
                <p>Saksikan keindahan dan momen berharga Desa Kembanglangit melalui lensa kamera. Setiap gambar adalah
                    jendela menuju pesona alam dan kehangatan aktivitas warga kami.</p>
            </div><!-- End Section Title -->

            <div class="container">
                @if ($galeris->isNotEmpty())
                    <div class="isotope-layout">
                        <div class="row gy-4 galeri-grid isotope-container" data-aos="fade-up" data-aos-delay="100">

                            @foreach ($galeris as $item)
                                <div class="col-lg-4 col-md-6 galeri-item isotope-item">
                                    <a href="{{ asset('storage/' . $item->gambar) }}" class="glightbox zoom-link"
                                        title="{{ $item->judul }}">
                                        <div class="galeri-card">
                                            <div class="image-container">
                                                <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid"
                                                    alt="{{ $item->judul }}" loading="lazy">
                                            </div>
                                            <div class="content">
                                                <h3>{{ $item->judul }}</h3>
                                            </div>
                                        </div>
                                    </a>
                                </div><!-- End Galeri Item -->
                            @endforeach

                        </div><!-- End Galeri Grid -->
                    </div>
                @else
                @endif

                <div class="text-end mt-5" data-aos="fade-up">
                    <a href="{{ route('galeri') }}" class="">
                        <span>Lihat Semua Galeri </span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>

        </section><!-- /Galeri Section -->
    </main>
@endsection
