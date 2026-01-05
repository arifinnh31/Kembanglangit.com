@extends('layouts.admin')

@section('content')
    {{-- Judul Halaman dan Tombol Tambah Baru --}}
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Manajemen Galeri</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.galeri.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Foto Baru
            </a>
        </div>
    </div>

    {{-- Grid untuk menampilkan semua foto galeri --}}
    <div class="row g-4">
        @forelse ($galeris as $item)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}" style="aspect-ratio: 4/3; object-fit: cover;">
                    <div class="card-body">
                        <p class="card-text">{{ $item->judul }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 text-end">
                        {{-- Form Hapus untuk setiap item --}}
                        <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST" class="d-inline" id="delete-form-{{ $item->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $item->id }}">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary text-center" role="alert">
                    Belum ada foto di galeri. Silakan klik "Tambah Foto Baru" untuk memulai.
                </div>
            </div>
        @endforelse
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
                const itemId = this.dataset.id;
                const deleteForm = document.getElementById(`delete-form-${itemId}`);

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Foto ini akan dihapus secara permanen!",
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