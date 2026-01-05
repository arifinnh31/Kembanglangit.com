@extends('layouts.app')

@section('title', $produk->nama . ' - Produk Desa Kembanglangit')
@section('description', $produk->deskripsi_singkat)

@section('body-class', 'page details-page')

@section('content')
    <main class="main">

        <!-- Breadcrumbs Section -->
        <section class="breadcrumbs-section">
            <div class="container">
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('produk.index') }}">Produk</a></li>
                        <li class="current">{{ $produk->nama }}</li>
                    </ol>
                </nav>
            </div>
        </section><!-- /Breadcrumbs Section -->

        <!-- Product Details Section -->
        <section id="product-details" class="product-details section">
            <div class="container">
                <div class="details-card-container" data-aos="fade-up">
                    <div class="row gy-5">

                        <!-- Product Gallery (Kiri) -->
                        <div class="col-lg-4">
                            <div class="product-gallery">
                                <div class="product-gallery-main">
                                    <a href="{{ asset('storage/' . $produk->thumbnail) }}" class="glightbox">
                                        <img src="{{ asset('storage/' . $produk->thumbnail) }}" alt="{{ $produk->nama }}"
                                            id="main-product-image">
                                    </a>
                                </div>

                                @if ($produk->images->count() > 1)
                                    <div
                                        class="product-gallery-thumbnails-wrapper {{ $produk->images->count() > 4 ? 'swiper init-swiper' : '' }}">

                                        @if ($produk->images->count() > 4)
                                            {{-- KONFIGURASI SWIPER TANPA NAVIGASI --}}
                                            <script type="application/json" class="swiper-config">
                                                {
                                                    "loop": false,
                                                    "speed": 600,
                                                    "spaceBetween": 15,
                                                    "slidesPerView": 4
                                                }
                                            </script>
                                        @endif

                                        <div class="{{ $produk->images->count() > 4 ? 'swiper-wrapper' : 'grid-wrapper' }}">
                                            @foreach ($produk->images as $image)
                                                <div class="{{ $produk->images->count() > 4 ? 'swiper-slide' : '' }}">
                                                    <div class="thumbnail-item"
                                                        onclick="changeImage('{{ asset('storage/' . $image->path_gambar) }}', this)">
                                                        <img src="{{ asset('storage/' . $image->path_gambar) }}"
                                                            alt="Thumbnail {{ $produk->nama }}">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Product Info (Kanan) -->
                        <div class="col-lg-8">
                            <div class="product-info">
                                <h1 class="product-title">{{ $produk->nama }}</h1>
                                <div class="product-meta">
                                    @if ($produk->pemilik)
                                        <span>Oleh: <strong>{{ $produk->pemilik }}</strong></span><span
                                            class="separator">|</span>
                                    @endif
                                    @if ($produk->kategori)
                                        <span>Kategori: <strong>{{ $produk->kategori }}</strong></span>
                                    @endif
                                </div>

                                {{-- Menampilkan harga awal dari varian pertama --}}
                                <div class="product-price" id="display-price">
                                    @if ($produk->variants->isNotEmpty())
                                        Rp {{ number_format($produk->variants->first()->harga, 0, ',', '.') }}
                                    @endif
                                </div>
                                <p class="product-short-description">{{ $produk->deskripsi_singkat }}</p>

                                {{-- Pilihan Varian ditampilkan HANYA JIKA ada lebih dari satu varian --}}
                                {{-- @if ($produk->variants->count() > 1) --}}
                                <div class="product-variations">
                                    <label class="form-label">Varian:</label>
                                    <div class="variation-buttons">
                                        @foreach ($produk->variants as $variant)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="variation"
                                                    id="var-{{ $variant->id }}"
                                                    data-price="Rp {{ number_format($variant->harga, 0, ',', '.') }}"
                                                    {{-- Varian pertama otomatis terpilih --}} {{ $loop->first ? 'checked' : '' }}>
                                                <label class="form-check-label"
                                                    for="var-{{ $variant->id }}">{{ $variant->nama_varian }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                {{-- @endif --}}

                                {{-- Tombol Aksi (Kontak & Marketplace) ditampilkan jika ada data --}}
                                @if (!empty($produk->kontak_marketplace))
                                    <div class="product-actions">
                                        @if (isset($produk->kontak_marketplace['whatsapp']))
                                            <a href="https://wa.me/{{ $produk->kontak_marketplace['whatsapp'] }}?text=Halo,%20saya%20tertarik%20dengan%20produk%20{{ $produk->nama }}"
                                                target="_blank" class="btn-action whatsapp">
                                                <i class="bi bi-whatsapp"></i> WhatsApp
                                            </a>
                                        @endif
                                        @if (isset($produk->kontak_marketplace['shopee']))
                                            <a href="{{ $produk->kontak_marketplace['shopee'] }}" target="_blank"
                                                class="btn-action shopee">
                                                <i class="bi bi-bag-check"></i> Beli di Shopee
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div><!-- End Row -->
                </div>
            </div>
        </section><!-- /Product Details Section -->

        <!-- Related Products Section -->
        @if ($produkLainnya->isNotEmpty())
            <section id="related-products" class="produk section">
                <div class="container section-title" data-aos="fade-up">
                    <h2>Lihat Produk Lainnya</h2>
                </div>
                <div class="container">
                    <div class="row gy-4">
                        @foreach ($produkLainnya as $itemLain)
                            <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                                <a href="{{ route('produk.show', $itemLain->slug) }}" class="produk-card">
                                    <div class="produk-image">
                                        <img src="{{ asset('storage/' . $itemLain->thumbnail) }}"
                                            alt="{{ $itemLain->nama }}" class="img-fluid">
                                    </div>
                                    <div class="produk-info">
                                        <h4 class="produk-title">{{ $itemLain->nama }}</h4>
                                        @if ($itemLain->variants->isNotEmpty())
                                            <span class="produk-price">Rp
                                                {{ number_format($itemLain->variants->first()->harga, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Logika untuk harga varian (tidak berubah)
            const variationRadios = document.querySelectorAll('input[name="variation"]');
            const priceDisplay = document.getElementById('display-price');
            if (variationRadios.length > 0 && priceDisplay) {
                variationRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        if (this.checked) {
                            priceDisplay.textContent = this.getAttribute('data-price');
                        }
                    });
                });
            }

            // Tambahkan class 'active' ke thumbnail pertama saat halaman dimuat
            const firstThumbnail = document.querySelector('.thumbnail-item');
            if (firstThumbnail) {
                firstThumbnail.classList.add('active');
            }
        });

        // --- FUNGSI changeImage DIPERBARUI ---
        function changeImage(imageSrc, clickedThumbnail) {
            // Ganti gambar utama
            const mainImage = document.getElementById('main-product-image');
            const mainImageLink = mainImage.parentElement;
            mainImage.src = imageSrc;
            mainImageLink.href = imageSrc;

            // Hapus class 'active' dari semua thumbnail
            document.querySelectorAll('.thumbnail-item').forEach(item => {
                item.classList.remove('active');
            });

            // Tambahkan class 'active' ke thumbnail yang baru diklik
            clickedThumbnail.classList.add('active');
        }
    </script>
@endpush
