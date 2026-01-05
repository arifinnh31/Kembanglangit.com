@extends('layouts.app')

@section('title', $potensi->nama . ' - Potensi Desa Kembanglangit')
@section('description', Str::limit(strip_tags($potensi->deskripsi), 155))

@section('body-class', 'page details-page')

@section('content')
    <main class="main">

        <!-- Breadcrumbs Section -->
        <section class="breadcrumbs-section">
            <div class="container">
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('potensi.index') }}">Potensi</a></li>
                        <li class="current">{{ $potensi->nama }}</li>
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
                        <div class="details-sidebar">
                            <article class="article">

                                <h1 class="title">{{ $potensi->nama }}</h1>

                                <div class="post-img swiper init-swiper my-4">
                                    <script type="application/json" class="swiper-config">
                                    { "loop": true, "speed": 600, "autoplay": { "delay": 5000 }, "slidesPerView": 1, "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true }, "navigation": { "nextEl": ".swiper-button-next", "prevEl": ".swiper-button-prev" } }
                                    </script>
                                    <div class="swiper-wrapper">
                                        @forelse ($potensi->images as $image)
                                            <div class="swiper-slide">
                                                <a href="{{ asset('storage/' . $image->path_gambar) }}" class="glightbox">
                                                    <img src="{{ asset('storage/' . $image->path_gambar) }}"
                                                        alt="Gambar {{ $potensi->nama }}" class="img-fluid">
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

                                <div class="content">
                                    {!! $potensi->deskripsi !!}
                                </div>

                            </article>
                        </div>
                    </div><!-- End Main Content Area -->

                    <!-- Sidebar -->
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="details-sidebar">
                            <div class="sidebar-heading">Lihat Potensi Lainnya</div>
                            <div class="sidebar-item-list">
                                @foreach ($potensiLainnya as $itemLain)
                                    <a href="{{ route('potensi.show', $itemLain->slug) }}" class="sidebar-item">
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
