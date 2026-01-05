@extends('layouts.app')

@section('body-class', 'page error-page')

@section('content')
    <main class="main">
        <section class="error-404 section">
            <div class="container text-center" data-aos="fade-up">

                <p class="error-number">404</p>
                <h2 class="error-title">Halaman Tidak Ditemukan</h2>

                <div class="error-actions">
                    <a href="{{ route('home') }}" class="btn-primary">
                        <i class="bi bi-house"></i>
                        <span>Kembali ke Halaman Utama</span>
                    </a>
                </div>

            </div>
        </section>
    </main>
@endsection
