@extends('layouts.app')

@section('title', 'Destinasi Wisata - Desa Kembanglangit')
@section('description',
    'Temukan destinasi wisata menarik di Desa Kembanglangit. Nikmati keindahan alam, agrowisata, dan
    tempat bersantai yang unik di Kecamatan Blado, Batang.')

@section('body-class', 'page wisata-page')

@section('content')
    <main class="main">

        <!-- Wisata Section -->
        <section id="wisata" class="wisata section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Wisata Desa</h2>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    @forelse ($wisatas as $wisata)
                        <div class="col-lg-4 col-md-6">
                            <a href="{{ route('wisata.show', $wisata->slug) }}" class="wisata-showcase-item">

                                <img src="{{ asset('storage/' . $wisata->thumbnail) }}" alt="{{ $wisata->nama }}"
                                    class="img-fluid">

                                <div class="wisata-caption">
                                    <h3>{{ $wisata->nama }}</h3>
                                </div>
                            </a>
                        </div><!-- End Wisata Card -->
                    @empty
                    @endforelse

                </div><!-- End Row -->

            </div>

        </section><!-- /Wisata Section -->

    </main>
@endsection
