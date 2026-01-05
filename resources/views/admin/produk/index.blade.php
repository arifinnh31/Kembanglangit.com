@extends('layouts.admin')

@section('content')
    {{-- Judul Halaman dan Tombol Tambah Baru --}}
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Manajemen Produk</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.produk.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Produk Baru
            </a>
        </div>
    </div>

    {{-- Tabel Data Produk --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Gambar</th>
                            <th scope="col">Nama Produk</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Jumlah Varian</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produks as $produk)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>
                                    {{-- Menggunakan accessor 'thumbnail' dari model Produk --}}
                                    <img src="{{ asset('storage/' . $produk->thumbnail) }}" alt="{{ $produk->nama }}"
                                        width="80" class="img-thumbnail">
                                </td>
                                <td>{{ $produk->nama }}</td>
                                <td>{{ $produk->kategori ?? '-' }}</td>
                                <td>{{ $produk->variants->count() }}</td>
                                <td>
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.produk.edit', $produk->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    {{-- Form dan Tombol Hapus --}}
                                    <form action="{{ route('admin.produk.destroy', $produk->id) }}" method="POST"
                                        class="d-inline" id="delete-form-{{ $produk->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger delete-btn"
                                            data-id="{{ $produk->id }}">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            {{-- Pesan jika tidak ada data --}}
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Script untuk notifikasi sukses menggunakan SweetAlert2 --}}
    @if (session('success'))
        <script>
            Swal.fire({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif

    {{-- Script untuk konfirmasi hapus menggunakan SweetAlert2 --}}
    <script>
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                const produkId = this.dataset.id;
                const deleteForm = document.getElementById(`delete-form-${produkId}`);

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data produk beserta seluruh variannya akan dihapus!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteForm.submit();
                    }
                })
            });
        });
    </script>
@endpush
