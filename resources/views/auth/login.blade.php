@extends('layouts.app')

@section('title', 'Masuk - ' . config('petcare.nama'))

@section('content')
<div class="container">
    <div class="kartu-auth">
        <h1>Masuk</h1>
        @if (session('galat'))<div class="alert alert-danger">{{ session('galat') }}</div>@endif
        <form method="post" action="{{ route('login.proses') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Buat akun</a></p>
    </div>
</div>
@endsection
