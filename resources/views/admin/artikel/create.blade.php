@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Tulis Artikel Baru</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Artikel
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    {{-- KOLOM UTAMA (KIRI) --}}
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Artikel</label>
                            <input type="text" class="form-control" id="judul" name="judul"
                                value="{{ old('judul') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="isi_lengkap" class="form-label">Isi Lengkap Artikel</label>
                            {{-- Textarea ini akan diubah menjadi CKEditor oleh JavaScript --}}
                            <textarea class="form-control" id="editor" name="isi_lengkap" rows="15">{{ old('isi_lengkap') }}</textarea>
                        </div>
                    </div>

                    {{-- KOLOM SIDEBAR (KANAN) --}}
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="kutipan" class="form-label">Kutipan Singkat</label>
                            <textarea class="form-control" id="kutipan" name="kutipan" rows="4"
                                placeholder="Tulis ringkasan singkat (maks 255 karakter) yang akan muncul di halaman daftar artikel.">{{ old('kutipan') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="penulis" class="form-label">Nama Penulis</label>
                            <input type="text" class="form-control" id="penulis" name="penulis"
                                value="{{ old('penulis', Auth::user()->name) }}">
                            <small class="form-text text-muted">Secara default akan diisi dengan nama Anda.</small>
                        </div>
                        <hr>
                        {{-- UPLOADER GAMBAR --}}
                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" name="images[]" id="image-upload" class="d-none" accept="image/*"
                                multiple>
                            <div class="image-preview-wrapper d-flex align-items-center flex-wrap gap-2"
                                id="image-preview-wrapper">
                                {{-- Konten dirender oleh JS --}}
                            </div>
                            <p class="text-muted small mt-1">Gambar pertama yang diupload akan menjadi thumbnail utama.</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-4">Publikasikan Artikel</button>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .image-preview-item,
        .image-upload-label {
            position: relative;
            width: 120px;
            height: 120px;
            border-radius: 8px;
            overflow: hidden;
        }

        .image-upload-label {
            border: 2px dashed #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            background-color: #fafafa;
            transition: border-color 0.3s;
        }

        .image-upload-label:hover {
            border-color: var(--accent-color);
        }

        .image-placeholder {
            text-align: center;
            color: #aaa;
        }

        .image-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-remove-btn {
            position: absolute;
            top: 2px;
            right: 2px;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            line-height: 0;
            font-size: 0.8rem;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#editor')).catch(error => {
            console.error(error);
        });

        document.addEventListener('DOMContentLoaded', function() {
            const imageUploadEl = document.getElementById('image-upload');
            const previewWrapperEl = document.getElementById('image-preview-wrapper');
            const maxFiles = 20;

            let existingFiles = [];

            let newFiles = new DataTransfer();

            const renderPreviews = async () => {
                previewWrapperEl.innerHTML = '';
                let totalFiles = existingFiles.length + newFiles.files.length;

                // Render gambar yang sudah ada (ini sinkron, jadi langsung jalan)
                existingFiles.forEach((file, index) => {
                    const item = document.createElement('div');
                    item.className = 'image-preview-item';
                    item.innerHTML = `
                    <img src="${file.src}" alt="Existing Image">
                    <button type="button" class="btn btn-danger btn-sm image-remove-btn" onclick="removeExistingFile(${index})">&times;</button>
                    <input type="hidden" name="existing_images[]" value="${file.id}">
                `;
                    previewWrapperEl.appendChild(item);
                });

                // Buat array of promises untuk membaca semua file BARU
                const newImagePromises = Array.from(newFiles.files).map((file, index) => {
                    return new Promise(resolve => {
                        const reader = new FileReader();
                        reader.onload = e => {
                            const item = document.createElement('div');
                            item.className = 'image-preview-item';
                            item.innerHTML = `
                            <img src="${e.target.result}" alt="${file.name}">
                            <button type="button" class="btn btn-danger btn-sm image-remove-btn" onclick="removeNewFile(${index})">&times;</button>
                        `;
                            resolve(item);
                        };
                        reader.readAsDataURL(file);
                    });
                });

                // Tunggu SEMUA gambar baru selesai dibaca
                const newImageItems = await Promise.all(newImagePromises);

                // SETELAH semua siap, baru tambahkan ke wrapper
                newImageItems.forEach(item => previewWrapperEl.appendChild(item));


                // Tampilkan tombol 'Tambah' di paling akhir jika slot masih ada
                if (totalFiles < maxFiles) {
                    const addButton = document.createElement('label');
                    addButton.htmlFor = 'image-upload';
                    addButton.className = 'image-upload-label';
                    addButton.innerHTML =
                        `<div class="image-placeholder"><i class="bi bi-plus fs-1"></i><span class="d-block mt-2">Tambah</span></div>`;
                    previewWrapperEl.appendChild(addButton);
                }
            };

            imageUploadEl.addEventListener('change', (e) => {
                for (let file of e.target.files) {
                    if (existingFiles.length + newFiles.files.length < maxFiles) {
                        newFiles.items.add(file);
                    } else {
                        Swal.fire('Batas Tercapai!',
                            `Anda hanya bisa memiliki maksimal ${maxFiles} gambar.`, 'warning');
                        break;
                    }
                }
                imageUploadEl.files = newFiles.files;
                renderPreviews();
            });

            window.removeExistingFile = (index) => {
                existingFiles.splice(index, 1);
                renderPreviews();
            };

            window.removeNewFile = (index) => {
                const dt = new DataTransfer();
                const files = Array.from(newFiles.files);
                files.splice(index, 1);
                files.forEach(file => dt.items.add(file));
                newFiles = dt;
                imageUploadEl.files = newFiles.files;
                renderPreviews();
            };

            renderPreviews();
        });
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
