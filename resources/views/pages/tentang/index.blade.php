@extends('layouts.app')

@section('title', 'Tentang Desa Kembanglangit - Sejarah dan Profil Desa')
@section('description',
    'Kenali lebih dekat Desa Kembanglangit. Temukan informasi lengkap mengenai sejarah, kondisi
    geografis, dan visi desa kami di Kecamatan Blado, Kabupaten Batang.')

@section('body-class', 'page tentang-page')

@section('content')
    <main class="main">

        <!-- Tentang Section -->
        <section id="tentang" class="tentang section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Tentang Desa</h2>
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
                                    {{ Str::limit(strip_tags($tentang->deskripsi), 2000) }}
                                </p>
                            </div>
                        </div>

                    </div>
                @else
                @endif

            </div>

        </section><!-- /Tentang Section -->

    </main>
@endsection
