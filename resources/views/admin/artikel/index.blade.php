@extends('layouts.admin')

@section('content')
    {{-- Judul Halaman dan Tombol Tambah Baru --}}
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Manajemen Artikel</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.artikel.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Tulis Artikel Baru
            </a>
        </div>
    </div>

    {{-- Tabel Data Artikel --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Gambar</th>
                            <th scope="col">Judul Artikel</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Dilihat</th>
                            <th scope="col">Tanggal Publikasi</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($artikels as $artikel)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>
                                    <img src="{{ asset('storage/' . $artikel->thumbnail) }}" alt="{{ $artikel->judul }}"
                                        width="80" class="img-thumbnail">
                                </td>
                                <td>{{ $artikel->judul }}</td>
                                <td>{{ $artikel->penulis }}</td>
                                <td>{{ $artikel->dilihat }}</td>
                                <td>{{ $artikel->created_at->translatedFormat('d M Y') }}</td>
                                <td>
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.artikel.edit', $artikel->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    {{-- Form dan Tombol Hapus --}}
                                    <form action="{{ route('admin.artikel.destroy', $artikel->id) }}" method="POST"
                                        class="d-inline" id="delete-form-{{ $artikel->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger delete-btn"
                                            data-id="{{ $artikel->id }}">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            {{-- Pesan jika tidak ada data --}}
                            <tr>
                                <td colspan="7" class="text-center">Belum ada artikel yang dipublikasikan.</td>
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
                const artikelId = this.dataset.id;
                const deleteForm = document.getElementById(`delete-form-${artikelId}`);

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Artikel ini akan dihapus secara permanen!",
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
