@extends('layouts.app')

@section('title', 'Produk Unggulan - Desa Kembanglangit')
@section('description',
    'Lihat dan dapatkan produk-produk unggulan hasil karya UMKM dan warga Desa Kembanglangit, mulai
    dari teh, kopi, hingga kerajinan tangan.')

@section('body-class', 'page produk-page')

@section('content')
    <main class="main">

        <!-- Produk Section -->
        <section id="produk" class="produk section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Produk Unggulan</h2>
            </div><!-- End Section Title -->

            <div class="container">
                <div class="row gy-4">

                    @forelse ($produks as $produk)
                        <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <a href="{{ route('produk.show', $produk->slug) }}" class="produk-card">
                                <div class="produk-image">
                                    <img src="{{ asset('storage/' . $produk->thumbnail) }}" alt="{{ $produk->nama }}"
                                        class="img-fluid">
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
                    @empty
                    @endforelse

                </div><!-- End Row -->
            </div>

        </section><!-- /Produk Section -->

    </main>
@endsection
