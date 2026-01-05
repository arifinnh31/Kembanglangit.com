@extends('layouts.app')

@section('title', $wisata->nama . ' - Wisata Desa Kembanglangit')
@section('description', Str::limit(strip_tags($wisata->deskripsi), 155))

@section('body-class', 'page details-page')

@section('content')
    <main class="main">

        <!-- Breadcrumbs Section -->
        <section class="breadcrumbs-section">
            <div class="container">
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('wisata.index') }}">Wisata</a></li>
                        <li class="current">{{ $wisata->nama }}</li>
                    </ol>
                </nav>
            </div>
        </section><!-- /Breadcrumbs Section -->

        <!-- Details Section -->
        <section id="details" class="details section">
            <div class="container">
                <div class="row gy-5">

                    <!-- Main Content Area -->
                    <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                        {{-- ========================================================= --}}
                        {{-- INI BAGIAN YANG SEHARUSNYA TIDAK PERNAH SAYA UBAH. MOHON MAAF. --}}
                        <div class="details-sidebar">
                            {{-- ========================================================= --}}
                            <article class="article">
                                <h1 class="title">{{ $wisata->nama }}</h1>

                                <!-- Gambar (Swiper) -->
                                <div class="post-img swiper init-swiper my-4">
                                    <script type="application/json" class="swiper-config">
                                    { "loop": true, "speed": 600, "autoplay": { "delay": 5000 }, "slidesPerView": 1, "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true }, "navigation": { "nextEl": ".swiper-button-next", "prevEl": ".swiper-button-prev" } }
                                    </script>
                                    <div class="swiper-wrapper">
                                        @forelse ($wisata->images as $image)
                                            <div class="swiper-slide">
                                                <a href="{{ asset('storage/' . $image->path_gambar) }}" class="glightbox">
                                                    <img src="{{ asset('storage/' . $image->path_gambar) }}"
                                                        alt="Gambar {{ $wisata->nama }}" class="img-fluid">
                                                </a>
                                            </div>
                                        @empty
                                            <div class="swiper-slide">
                                                <img src="{{ asset('assets/img/placeholder.png') }}" alt="Tidak ada gambar"
                                                    class="img-fluid">
                                            </div>
                                        @endforelse
                                    </div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                    <div class="swiper-pagination"></div>
                                </div>

                                <!-- Isi Konten Artikel -->
                                <div class="content">
                                    {!! $wisata->deskripsi !!}
                                </div>
                            </article>
                        </div>
                    </div><!-- End Main Content Area -->

                    <!-- Sidebar -->
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="details-sidebar">

                            <div class="sidebar-heading">Informasi Wisata</div>

                            <div class="sidebar-info-list">
                                @if ($wisata->htm)
                                    <div class="info-item">
                                        <i class="bi bi-cash-coin"></i>
                                        <div class="info-content">
                                            <strong>HTM</strong>
                                            <span>Rp {{ number_format($wisata->htm, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if ($wisata->jam_buka && $wisata->jam_tutup)
                                    <div class="info-item">
                                        <i class="bi bi-clock"></i>
                                        <div class="info-content">
                                            <strong>Jam Buka</strong>
                                            <span>{{ \Carbon\Carbon::parse($wisata->jam_buka)->format('H.i') }} –
                                                {{ \Carbon\Carbon::parse($wisata->jam_tutup)->format('H.i') }} WIB</span>
                                        </div>
                                    </div>
                                @endif
                                @if ($wisata->lokasi)
                                    <div class="info-item">
                                        <i class="bi bi-geo-alt"></i>
                                        <div class="info-content">
                                            <strong>Lokasi</strong>
                                            <span>{{ $wisata->lokasi }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if ($wisata->google_maps)
                                <div class="sidebar-heading mt-5">Peta Lokasi</div>
                                <div class="sidebar-map mt-3">
                                    {!! $wisata->peta !!}
                                </div>
                            @endif

                            @if (!empty($wisata->sosial_media))
                                <div class="sidebar-heading mt-5">Hubungi & Ikuti</div>
                                <div class="sidebar-social-links">

                                    @if (isset($wisata->sosial_media['whatsapp']))
                                        <a href="https://wa.me/{{ $wisata->sosial_media['whatsapp'] }}" target="_blank"
                                            class="social-link whatsapp"><i class="bi bi-whatsapp"></i> <span>Hubungi via
                                                WhatsApp</span></a>
                                    @endif

                                    @if (isset($wisata->sosial_media['instagram']))
                                        <a href="https://instagram.com/{{ $wisata->sosial_media['instagram'] }}"
                                            target="_blank" class="social-link instagram"><i class="bi bi-instagram"></i>
                                            <span>&#64;{{ $wisata->sosial_media['instagram'] }}</span></a>
                                    @endif

                                    @if (isset($wisata->sosial_media['facebook']))
                                        <a href="https://facebook.com/{{ $wisata->sosial_media['facebook'] }}"
                                            target="_blank" class="social-link facebook"><i class="bi bi-facebook"></i>
                                            <span>Kunjungi Facebook</span></a>
                                    @endif

                                    @if (isset($wisata->sosial_media['tiktok']))
                                        <a href="https://tiktok.com/@/{{ $wisata->sosial_media['tiktok'] }}"
                                            target="_blank" class="social-link tiktok"><i class="bi bi-tiktok"></i>
                                            <span>Ikuti di TikTok</span></a>
                                    @endif

                                    @if (isset($wisata->sosial_media['youtube']))
                                        <a href="https://youtube.com/{{ $wisata->sosial_media['youtube'] }}"
                                            target="_blank" class="social-link youtube"><i class="bi bi-youtube"></i>
                                            <span>Lihat di YouTube</span></a>
                                    @endif

                                </div>
                            @endif

                            <div class="sidebar-heading mt-5">Lihat Wisata Lainnya</div>
                            <div class="sidebar-item-list">
                                @foreach ($wisataLainnya as $itemLain)
                                    <a href="{{ route('wisata.show', $itemLain->slug) }}" class="sidebar-item">
                                        <div class="sidebar-item-img">
                                            <img src="{{ asset('storage/' . $itemLain->thumbnail) }}"
                                                alt="{{ $itemLain->nama }}">
                                        </div>
                                        <div class="sidebar-item-content">
                                            <h4>{{ $itemLain->nama }}</h4>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div><!-- End Sidebar -->

                </div>
            </div>
        </section><!-- /Details Section -->

    </main>
@endsection
