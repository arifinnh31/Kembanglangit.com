@extends('layouts.auth')

@section('content')
<main class="main">
    <div class="container" style="padding-top: 10vh; padding-bottom: 10vh;">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                
                {{-- Logo di atas card --}}
                <div class="text-center mb-4">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Desa" style="max-height: 125px;">
                    </a>
                </div>

                {{-- Card untuk Form Login --}}
                <div class="card shadow-sm">
                    <div class="card-header border-0 bg-white text-center pt-4">
                        <h4>Login Admin</h4>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger mb-3" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary" style="background-color: var(--accent-color); border: none; padding: 10px;">Login</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Kembali ke Beranda --}}
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}">← Kembali ke Beranda</a>
                </div>
                
            </div>
        </div>
    </div>
</main>
@endsection