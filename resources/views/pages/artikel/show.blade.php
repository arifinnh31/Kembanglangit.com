@extends('layouts.app')

@section('title', $artikel->judul)
@section('description', $artikel->kutipan)

@section('body-class', 'page details-page')

@section('content')
    <main class="main">

        <!-- Breadcrumbs Section -->
        <section class="breadcrumbs-section">
            <div class="container">
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('artikel.index') }}">Artikel</a></li>
                        <li class="current">{{ Str::limit($artikel->judul, 30) }}</li>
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

                                <h1 class="title">{{ $artikel->judul }}</h1>

                                <!-- Meta Info -->
                                <div class="post-meta">
                                    <span class="meta-item"><i class="bi bi-person"></i> Oleh:
                                        {{ $artikel->penulis }}</span>
                                    <span class="meta-item"><i class="bi bi-clock"></i>
                                        {{ \Carbon\Carbon::parse($artikel->created_at)->translatedFormat('d F Y') }}</span>
                                    <span class="meta-item"><i class="bi bi-eye"></i> {{ $artikel->dilihat }} Dilihat</span>
                                </div>

                                <!-- Gambar Utama (Swiper) -->
                                <div class="post-img swiper init-swiper my-4">
                                    <script type="application/json" class="swiper-config">
                                    { "loop": true, "speed": 600, "autoplay": { "delay": 5000 }, "slidesPerView": 1, "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true }, "navigation": { "nextEl": ".swiper-button-next", "prevEl": ".swiper-button-prev" } }
                                </script>
                                    <div class="swiper-wrapper">
                                        @forelse ($artikel->images as $image)
                                            <div class="swiper-slide">
                                                <a href="{{ asset('storage/' . $image->path_gambar) }}" class="glightbox">
                                                    <img src="{{ asset('storage/' . $image->path_gambar) }}"
                                                        alt="Gambar {{ $artikel->judul }}" class="img-fluid">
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
                                    {!! $artikel->isi_lengkap !!}
                                </div>

                                <!-- Share Buttons -->
                                <div class="post-share">
                                    <h4>Bagikan Artikel ini:</h4>

                                    @php
                                        $shareUrl = url()->current();
                                        $shareText = urlencode($artikel->judul);
                                    @endphp

                                    <div class="social-links">
                                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}"
                                            target="_blank" title="Bagikan ke Twitter"><i class="bi bi-twitter-x"></i></a>
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                                            target="_blank" title="Bagikan ke Facebook"><i class="bi bi-facebook"></i></a>
                                        <a href="https://api.whatsapp.com/send?text={{ $shareText }}%20{{ $shareUrl }}"
                                            target="_blank" title="Bagikan ke WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                        <a href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareText }}"
                                            target="_blank" title="Bagikan ke Telegram"><i class="bi bi-telegram"></i></a>
                                        <a href="#" id="copy-link-btn" title="Salin Tautan">
                                            <i class="bi bi-link-45deg"></i>
                                        </a>
                                    </div>
                                </div>

                            </article>
                        </div>
                    </div><!-- End Main Content Area -->

                    <!-- Sidebar -->
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="details-sidebar">
                            <div class="sidebar-heading">Artikel Lainnya</div>
                            <div class="sidebar-item-list">

                                @foreach ($artikelLainnya as $itemLain)
                                    <a href="{{ route('artikel.show', $itemLain->slug) }}" class="sidebar-item">
                                        <div class="sidebar-item-img">
                                            <img src="{{ asset('storage/' . $itemLain->thumbnail) }}"
                                                alt="{{ $itemLain->judul }}">
                                        </div>
                                        <div class="sidebar-item-content">
                                            <h4>{{ $itemLain->judul }}</h4>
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const copyButton = document.getElementById('copy-link-btn');

            if (copyButton) {
                copyButton.addEventListener('click', function(event) {
                    event.preventDefault();
                    const urlToCopy = window.location.href;

                    // Coba gunakan Clipboard API modern terlebih dahulu
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(urlToCopy).then(() => {
                            showCopySuccess(copyButton);
                        }).catch(err => {
                            console.error('Modern copy failed: ', err);
                            fallbackCopyTextToClipboard(urlToCopy,
                                copyButton); // Coba metode fallback jika gagal
                        });
                    } else {
                        // Jika Clipboard API tidak didukung sama sekali, langsung gunakan fallback
                        fallbackCopyTextToClipboard(urlToCopy, copyButton);
                    }
                });
            }

            // Fungsi untuk metode copy fallback (metode lama)
            function fallbackCopyTextToClipboard(text, button) {
                const textArea = document.createElement("textarea");
                textArea.value = text;

                // Hindari scroll ke bawah saat elemen ditambahkan
                textArea.style.top = "0";
                textArea.style.left = "0";
                textArea.style.position = "fixed";

                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();

                try {
                    const successful = document.execCommand('copy');
                    if (successful) {
                        showCopySuccess(button);
                    } else {
                        alert('Gagal menyalin tautan.');
                    }
                } catch (err) {
                    console.error('Fallback copy failed: ', err);
                    alert('Gagal menyalin tautan.');
                }

                document.body.removeChild(textArea);
            }

            // Fungsi untuk menampilkan feedback visual setelah berhasil
            function showCopySuccess(button) {
                // alert('Tautan berhasil disalin!');
                const icon = button.querySelector('i');
                if (icon) {
                    icon.classList.remove('bi-clipboard');
                    icon.classList.add('bi-check-lg');

                    setTimeout(() => {
                        icon.classList.remove('bi-check-lg');
                        icon.classList.add('bi-clipboard');
                    }, 2000);
                }
            }
        });
    </script>
@endpush
