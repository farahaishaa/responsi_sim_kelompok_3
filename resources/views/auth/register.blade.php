@extends('layouts.app')

@section('title', 'Buat akun - ' . config('petcare.nama'))

@section('content')
<div class="container">
    <div class="kartu-auth">
        <h1>Buat akun pemilik hewan</h1>
        @if (session('galat'))<div class="alert alert-danger">{{ session('galat') }}</div>@endif
        <form method="post" action="{{ route('register.proses') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="nama">Nama lengkap</label>
                <input id="nama" name="nama" class="form-control" value="{{ old('nama') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                <div class="form-text">Minimal 6 karakter.</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password2">Ulangi password</label>
                <input type="password" id="password2" name="password2" class="form-control" minlength="6" required>
            </div>
            <button class="btn btn-primary w-100">Buat akun</button>
        </form>
        <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
