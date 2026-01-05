@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-success" role="alert">
                Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>! Anda login sebagai
                <strong>{{ ucfirst(Auth::user()->role) }}</strong>.
            </div>
        </div>
    </div>

    <h4>Ringkasan Konten Website</h4>
    <div class="row g-4 mt-1">

        <!-- Card Potensi -->
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;">
                            <i class="bi bi-lightbulb fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-1">Total Potensi</h5>
                        <p class="card-text fs-4 fw-bold">{{ $jumlahPotensi }}</p>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 text-end">
                    <a href="{{ route('admin.potensi.index') }}" class="btn btn-sm btn-outline-info">Kelola Potensi →</a>
                </div>
            </div>
        </div>

        <!-- Card Wisata -->
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;">
                            <i class="bi bi-map fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-1">Total Wisata</h5>
                        <p class="card-text fs-4 fw-bold">{{ $jumlahWisata }}</p>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 text-end">
                    <a href="{{ route('admin.wisata.index') }}" class="btn btn-sm btn-outline-success">Kelola Wisata →</a>
                </div>
            </div>
        </div>

        <!-- Card Artikel -->
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;">
                            <i class="bi bi-newspaper fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-1">Total Artikel</h5>
                        <p class="card-text fs-4 fw-bold">{{ $jumlahArtikel }}</p>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 text-end">
                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-sm btn-outline-primary">Kelola Artikel →</a>
                </div>
            </div>
        </div>

        <!-- Card Produk -->
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-1">Total Produk</h5>
                        <p class="card-text fs-4 fw-bold">{{ $jumlahProduk }}</p>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 text-end">
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-warning">Kelola Produk →</a>
                </div>
            </div>
        </div>

        <!-- Card Galeri -->
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;">
                            <i class="bi bi-images fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-1">Total Galeri</h5>
                        <p class="card-text fs-4 fw-bold">{{ $jumlahGaleri }}</p>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 text-end">
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-outline-danger">Kelola Galeri →</a>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    @if (session('login-success'))
        <script>
            Swal.fire({
                title: "Login Berhasil!",
                text: "{{ session('login-success') }} Selamat datang kembali, {{ Auth::user()->name }}.",
                icon: "success",
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif
@endpush
