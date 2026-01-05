@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Wisata: {{ $wisata->nama }}</h1>
        <a href="{{ route('admin.wisata.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.wisata.update', $wisata->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- KOLOM UTAMA (KIRI) --}}
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Wisata</label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                value="{{ old('nama', $wisata->nama) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="editor" name="deskripsi" rows="10">{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="lokasi" name="lokasi" rows="2">{{ old('lokasi', $wisata->lokasi) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="google_maps" class="form-label">Iframe Google Maps</label>
                            <textarea class="form-control" id="google_maps" name="google_maps" rows="3"
                                placeholder='<iframe src="..."></iframe>'>{{ old('google_maps', $wisata->google_maps) }}</textarea>
                            <small class="form-text text-muted">Salin kode "Sematkan peta" dari Google Maps.</small>
                        </div>
                    </div>

                    {{-- KOLOM SIDEBAR (KANAN) --}}
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="htm" class="form-label">Harga Tiket Masuk (HTM)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="htm" name="htm"
                                    value="{{ old('htm', $wisata->htm) }}" placeholder="Contoh: 15000">
                            </div>
                            <small class="form-text text-muted">Kosongkan jika gratis atau tidak ada tiket.</small>
                        </div>
                        <div class="mb-3">
                            <label for="jam_buka" class="form-label">Jam Operasional</label>
                            <div class="input-group">
                                <input type="time" class="form-control" name="jam_buka"
                                    value="{{ old('jam_buka', $wisata->jam_buka ? \Carbon\Carbon::parse($wisata->jam_buka)->format('H:i') : '') }}">
                                <span class="input-group-text">s/d</span>
                                <input type="time" class="form-control" name="jam_tutup"
                                    value="{{ old('jam_tutup', $wisata->jam_tutup ? \Carbon\Carbon::parse($wisata->jam_tutup)->format('H:i') : '') }}">
                            </div>
                        </div>

                        <hr>

                        {{-- Input Sosial Media dengan data yang sudah ada --}}
                        <div class="mb-3">
                            <label class="form-label">Sosial Media & Kontak</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text" style="width: 40px;"><i class="bi bi-instagram"></i></span>
                                <input type="text" class="form-control" name="sosial_media[instagram]"
                                    placeholder="Username Instagram"
                                    value="{{ old('sosial_media.instagram', $wisata->sosial_media['instagram'] ?? '') }}">
                            </div>
                            <div class="input-group mb-2">
                                <span class="input-group-text" style="width: 40px;"><i class="bi bi-facebook"></i></span>
                                <input type="text" class="form-control" name="sosial_media[facebook]"
                                    placeholder="Username Facebook"
                                    value="{{ old('sosial_media.facebook', $wisata->sosial_media['facebook'] ?? '') }}">
                            </div>
                            <div class="input-group mb-2">
                                <span class="input-group-text" style="width: 40px;"><i class="bi bi-tiktok"></i></span>
                                <input type="text" class="form-control" name="sosial_media[tiktok]"
                                    placeholder="Username TikTok"
                                    value="{{ old('sosial_media.tiktok', $wisata->sosial_media['tiktok'] ?? '') }}">
                            </div>
                            <div class="input-group mb-2">
                                <span class="input-group-text" style="width: 40px;"><i class="bi bi-youtube"></i></span>
                                <input type="text" class="form-control" name="sosial_media[youtube]"
                                    placeholder="Channel ID YouTube"
                                    value="{{ old('sosial_media.youtube', $wisata->sosial_media['youtube'] ?? '') }}">
                            </div>
                            <div class="input-group mb-2">
                                <span class="input-group-text" style="width: 40px;"><i class="bi bi-whatsapp"></i></span>
                                <input type="text" class="form-control" name="sosial_media[whatsapp]"
                                    placeholder="No. WhatsApp (cth: 62812...)"
                                    value="{{ old('sosial_media.whatsapp', $wisata->sosial_media['whatsapp'] ?? '') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- UPLOADER GAMBAR --}}
                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <div id="image-preview-wrapper"
                        class="image-preview-wrapper d-flex align-items-center flex-wrap gap-2">
                        {{-- Konten dirender oleh JS --}}
                    </div>
                    {{-- Input file tersembunyi untuk gambar baru --}}
                    <input type="file" name="images[]" id="image-upload" class="d-none" accept="image/*" multiple>
                    {{-- Hidden inputs untuk gambar lama akan dibuat oleh JS --}}
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    {{-- CSS tetap sama seperti halaman create --}}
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

            let existingFiles = @json(
                $wisata->images->map(function ($image) {
                    return ['id' => $image->id, 'src' => asset('storage/' . $image->path_gambar)];
                }));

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

            renderPreviews(); // Panggil pertama kali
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
