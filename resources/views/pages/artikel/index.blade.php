@extends('layouts.app')

@section('title', 'Artikel dan Berita - Desa Kembanglangit')
@section('description',
    'Ikuti berita dan informasi terkini seputar kegiatan, inovasi, dan perkembangan terbaru di Desa
    Kembanglangit.')

@section('body-class', 'page berita-page')

@section('content')
    <main class="main">

        <!-- Artikel Section -->
        <section id="berita" class="berita section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Artikel Terbaru</h2>
            </div><!-- End Section Title -->

            <div class="container">
                <div class="row gy-4">

                    @forelse ($artikels as $artikel)
                        <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <a href="{{ route('artikel.show', $artikel->slug) }}" class="berita-card">
                                <div class="berita-image">
                                    <img src="{{ asset('storage/' . $artikel->thumbnail) }}" alt="{{ $artikel->judul }}"
                                        class="img-fluid">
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
                                            <span>{{ \Carbon\Carbon::parse($artikel->created_at)->translatedFormat('d F Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div><!-- End Artikel Item -->
                    @empty
                    @endforelse

                </div><!-- End Row -->
            </div>

        </section><!-- /Berita Section -->

    </main>
@endsection
