@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Produk: {{ $produk->nama }}</h1>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    {{-- KOLOM KIRI (INFO UTAMA PRODUK) --}}
                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                value="{{ old('nama', $produk->nama) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi_singkat" class="form-label">Deskripsi Singkat</label>
                            <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="4">{{ old('deskripsi_singkat', $produk->deskripsi_singkat) }}</textarea>
                        </div>
                        {{-- UPLOADER GAMBAR --}}
                        <div class="mb-3">
                            <label class="form-label">Gambar Produk</label>
                            <div id="image-preview-wrapper"
                                class="image-preview-wrapper d-flex align-items-center flex-wrap gap-2"></div>
                            <input type="file" name="images[]" id="image-upload" class="d-none" accept="image/*"
                                multiple>
                        </div>
                    </div>

                    {{-- KOLOM KANAN (META & KONTAK) --}}
                    <div class="col-md-5">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <label for="pemilik" class="form-label">Pemilik</label>
                                <input type="text" class="form-control" id="pemilik" name="pemilik"
                                    value="{{ old('pemilik', $produk->pemilik) }}">
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                <input type="text" class="form-control" id="kategori" name="kategori"
                                    value="{{ old('kategori', $produk->kategori) }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kontak & Marketplace</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text" style="width: 40px;"><i class="bi bi-whatsapp"></i></span>
                                <input type="text" class="form-control" name="kontak_marketplace[whatsapp]"
                                    placeholder="No. WhatsApp (cth: 62812...)"
                                    value="{{ old('kontak_marketplace.whatsapp', $produk->kontak_marketplace['whatsapp'] ?? '') }}">
                            </div>
                            <div class="input-group mb-2">
                                <span class="input-group-text" style="width: 40px;"><i class="bi bi-shop"></i></span>
                                <input type="text" class="form-control" name="kontak_marketplace[shopee]"
                                    placeholder="Link Toko Shopee"
                                    value="{{ old('kontak_marketplace.shopee', $produk->kontak_marketplace['shopee'] ?? '') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                {{-- BAGIAN INPUT VARIAN DINAMIS --}}
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Varian Produk</h5>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="add-variant-btn">
                                <i class="bi bi-plus-lg"></i> Tambah Varian
                            </button>
                        </div>
                        <div id="variants-container">
                            {{-- Baris varian yang ada akan dirender di sini oleh JavaScript --}}
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-4">Simpan Perubahan</button>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const imageUploadEl = document.getElementById('image-upload');
            const previewWrapperEl = document.getElementById('image-preview-wrapper');
            const maxFiles = 20;

            // Pastikan elemen ada sebelum melanjutkan
            if (imageUploadEl && previewWrapperEl) {
                let existingFiles = @json(
                    $produk->images->map(function ($image) {
                        return ['id' => $image->id, 'src' => asset('storage/' . $image->path_gambar)];
                    }));
                let newFiles = new DataTransfer();

                const renderPreviews = async () => {
                    previewWrapperEl.innerHTML = '';
                    let totalFiles = existingFiles.length + newFiles.files.length;

                    existingFiles.forEach((file, index) => {
                        const item = document.createElement('div');
                        item.className = 'image-preview-item';
                        item.innerHTML =
                            `<img src="${file.src}" alt="Existing Image"><button type="button" class="btn btn-danger btn-sm image-remove-btn" onclick="removeExistingFile(${index})">&times;</button><input type="hidden" name="existing_images[]" value="${file.id}">`;
                        previewWrapperEl.appendChild(item);
                    });

                    const newImagePromises = Array.from(newFiles.files).map((file, index) => {
                        return new Promise(resolve => {
                            const reader = new FileReader();
                            reader.onload = e => {
                                const item = document.createElement('div');
                                item.className = 'image-preview-item';
                                item.innerHTML =
                                    `<img src="${e.target.result}" alt="${file.name}"><button type="button" class="btn btn-danger btn-sm image-remove-btn" onclick="removeNewFile(${index})">&times;</button>`;
                                resolve(item);
                            };
                            reader.readAsDataURL(file);
                        });
                    });

                    const newImageItems = await Promise.all(newImagePromises);
                    newImageItems.forEach(item => previewWrapperEl.appendChild(item));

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
                        if ((existingFiles.length + newFiles.files.length) < maxFiles) {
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
            }

            const container = document.getElementById('variants-container');
            const addButton = document.getElementById('add-variant-btn');

            // Pastikan elemen ada sebelum melanjutkan
            if (container && addButton) {
                let variantIndex = 0;

                const addVariantRow = (variant = null) => {
                    const variantId = variant ? variant.id : '';
                    const variantNama = variant ? variant.nama_varian : '';
                    const variantHarga = variant ? variant.harga : '';

                    const newRow = document.createElement('div');
                    newRow.classList.add('row', 'align-items-center', 'mb-2', 'variant-row');
                    newRow.innerHTML = `
                        <input type="hidden" name="variants[${variantIndex}][id]" value="${variantId}">
                        <div class="col-md-6">
                            <input type="text" name="variants[${variantIndex}][nama_varian]" class="form-control form-control-sm" placeholder="Nama Varian" required value="${variantNama}">
                        </div>
                        <div class="col-md-5">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="variants[${variantIndex}][harga]" class="form-control form-control-sm" placeholder="Harga" required min="0" value="${variantHarga}">
                            </div>
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-variant-btn"><i class="bi bi-trash"></i></button>
                        </div>
                    `;
                    container.appendChild(newRow);
                    variantIndex++;
                };

                addButton.addEventListener('click', () => addVariantRow());

                container.addEventListener('click', function(e) {
                    if (e.target.closest('.remove-variant-btn')) {
                        e.target.closest('.variant-row').remove();
                    }
                });

                const existingVariants = @json($produk->variants);
                if (existingVariants && existingVariants.length > 0) {
                    existingVariants.forEach(variant => {
                        addVariantRow(variant);
                    });
                } else {
                    addVariantRow();
                }
            }
        });
    </script>

    {{-- Script untuk notifikasi error --}}
    @if ($errors->any())
        <script>
            Swal.fire({
                title: "Gagal!",
                html: `<ul class="list-unstyled text-start">@foreach ($errors->all() as $error)<li class="mb-1"><i class="bi bi-exclamation-circle-fill text-danger me-2"></i>{{ $error }}</li>@endforeach</ul>`,
                icon: "error",
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endpush
