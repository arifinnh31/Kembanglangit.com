@extends('layouts.app')

@section('title', 'Potensi Desa - Desa Kembanglangit')
@section('description',
    'Jelajahi berbagai potensi unggulan yang dimiliki Desa Kembanglangit, mulai dari perkebunan teh
    dan kopi hingga keindahan alam yang asri.')

@section('body-class', 'page potensi-page')

@section('content')
    <main class="main">

        <!-- Potensi Section -->
        <section id="potensi" class="potensi section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Potensi Desa</h2>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    @forelse ($potensis as $potensi)
                        <div class="col-lg-4 col-md-6">
                            <a href="{{ route('potensi.show', $potensi->slug) }}" class="potensi-item">
                                <div class="potensi-image">
                                    <img src="{{ asset('storage/' . $potensi->thumbnail) }}" alt="{{ $potensi->nama }}">
                                </div>
                                <div class="potensi-caption">
                                    <h5>{{ $potensi->nama }}</h5>
                                </div>
                            </a>
                        </div><!-- End Card -->
                    @empty
                    @endforelse

                </div><!-- End Row -->

            </div>

        </section><!-- /Potensi Section -->

    </main>
@endsection
