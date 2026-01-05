@extends('layouts.app')

@section('title', 'Galeri Foto - Desa Kembanglangit')
@section('description', 'Saksikan keindahan dan momen berharga Desa Kembanglangit melalui koleksi foto di galeri kami.
    Lihat pesona alam dan kegiatan warga desa.')

@section('body-class', 'page galeri-page')

@section('content')
    <main class="main">

        <!-- Galeri Section -->
        <section id="galeri" class="galeri section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Galeri Desa</h2>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="isotope-layout">
                    <div class="row gy-4 galeri-grid isotope-container" data-aos="fade-up" data-aos-delay="100">

                        @forelse ($galeris as $item)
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
                        @empty
                        @endforelse

                    </div><!-- End Galeri Grid -->
                </div>

            </div>

        </section><!-- /Galeri Section -->

    </main>
@endsection
