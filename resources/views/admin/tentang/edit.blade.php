@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Halaman Tentang</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.tentang.update') }}" method="POST" enctype="multipart/form-data" id="tentang-form">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="editor" name="deskripsi" rows="10">{{ old('deskripsi', $tentang->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Utama</label>
                    <div id="image-preview-container" class="mt-2">
                        <input type="file" name="path_gambar" id="image-upload" class="d-none" accept="image/*">

                        <label for="image-upload" class="image-preview-label" id="image-label">
                            {{-- Jika ada gambar, tampilkan --}}
                            @if ($tentang->path_gambar)
                                <img src="{{ asset('storage/' . $tentang->path_gambar) }}" alt="Preview Gambar"
                                    class="image-preview" id="image-preview">
                                <button type="button" class="btn btn-danger btn-sm image-remove-btn"
                                    id="image-remove-btn"><i class="bi bi-x"></i></button>
                            @else
                                {{-- Jika tidak ada gambar, tampilkan ikon tambah --}}
                                <div class="image-placeholder">
                                    <i class="bi bi-plus fs-1"></i>
                                    <span class="d-block mt-2">Pilih Gambar</span>
                                </div>
                                <img src="#" alt="Preview Gambar" class="image-preview d-none" id="image-preview">
                                <button type="button" class="btn btn-danger btn-sm image-remove-btn d-none"
                                    id="image-remove-btn"><i class="bi bi-x"></i></button>
                            @endif
                        </label>

                    </div>
                    <p class="text-muted small mt-1">Klik kotak untuk memilih atau mengganti gambar</p>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    {{-- Kita push CSS kustom ke layout admin --}}
    <style>
        #image-preview-container {
            position: relative;
            width: 250px;
            height: 250px;
        }

        .image-preview-label {
            position: relative;
            width: 100%;
            height: 100%;
            border: 2px dashed #ddd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
            background-color: #fafafa;
            transition: border-color 0.3s;
        }

        .image-preview-label:hover {
            border-color: var(--accent-color);
        }

        .image-placeholder {
            text-align: center;
            color: #aaa;
        }

        .image-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
    </style>
@endpush

@push('scripts')
    {{-- Inisialisasi CKEditor --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });

        // Logika untuk image preview
        const imageUpload = document.getElementById('image-upload');
        const imagePreview = document.getElementById('image-preview');
        const imageRemoveBtn = document.getElementById('image-remove-btn');
        const imagePlaceholder = document.querySelector('.image-placeholder');

        imageUpload.addEventListener('change', function(event) {
            if (event.target.files && event.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('d-none');
                    imageRemoveBtn.classList.remove('d-none');
                    if (imagePlaceholder) {
                        imagePlaceholder.classList.add('d-none');
                    }
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        });

        imageRemoveBtn.addEventListener('click', function(event) {
            event.preventDefault();
            imageUpload.value = ''; // Mengosongkan input file
            imagePreview.src = '#';
            imagePreview.classList.add('d-none');
            imageRemoveBtn.classList.add('d-none');
            if (imagePlaceholder) {
                imagePlaceholder.classList.remove('d-none');
            }
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif
@endpush
