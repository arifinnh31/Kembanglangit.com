@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Tambah Foto Baru ke Galeri</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Galeri
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        {{-- Input Judul --}}
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Foto</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul"
                                name="judul" value="{{ old('judul') }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Input Gambar dengan Pratinjau --}}
                        <div class="mb-3">
                            <label for="gambar" class="form-label">File Gambar</label>
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar"
                                name="gambar" accept="image/*" required onchange="previewImage(event)">
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Area Pratinjau Gambar --}}
                        <div class="mb-3">
                            <label class="form-label">Pratinjau:</label>
                            <img id="image-preview" src="{{ asset('assets/img/placeholder.png') }}" alt="Pratinjau Gambar"
                                class="img-thumbnail" style="max-height: 250px;">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Simpan ke Galeri</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Fungsi sederhana untuk pratinjau gambar sebelum diunggah
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('image-preview');
                output.src = reader.result;
            };
            // Pastikan ada file yang dipilih
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>

    @if ($errors->any())
        <script>
            Swal.fire({
                title: "Gagal!",
                html: `
                    <ul class="list-unstyled text-start">
                        @foreach ($errors->all() as $error)
                            <li class="mb-1"><i class="bi bi-exclamation-circle-fill text-danger me-2"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                `,
                icon: "error",
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endpush
