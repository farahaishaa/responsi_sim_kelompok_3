@extends('layouts.app')

@section('title', 'Pembayaran berhasil - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    @include('partials.stepper', ['aktif' => 5])
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
            <div class="tanda-sukses" aria-hidden="true">✓</div>
            <h1 class="judul-halaman">Pembayaran berhasil</h1>
            <p class="text-muted mx-auto">Kandang untuk {{ $res['nama_hewan'] }} sudah dipesan. Antar hewanmu pada tanggal masuk, dan baca catatan hariannya di halaman riwayat.</p>

            <div class="card card-body text-start my-4">
                <table class="table table-sm mb-0">
                    <tr><td>Kode referensi</td><td class="text-end fw-bold">{{ $bayar['kode_ref'] ?? '-' }}</td></tr>
                    <tr><td>Layanan</td><td class="text-end">{{ $layanan['nama'] ?? '-' }}</td></tr>
                    <tr><td>Nama hewan</td><td class="text-end">{{ $res['nama_hewan'] }}</td></tr>
                    <tr><td>Tanggal</td><td class="text-end">{{ $t->tanggal($res['tgl_masuk']) }} sampai {{ $t->tanggal($res['tgl_keluar']) }}</td></tr>
                    <tr><td>Metode</td><td class="text-end">{{ $bayar['metode'] ?? '-' }}</td></tr>
                    <tr class="fw-bold"><td>Total dibayar</td><td class="text-end">{{ $t->rupiah($res['total']) }}</td></tr>
                </table>
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a class="btn btn-primary" href="{{ route('riwayat') }}">Lihat riwayat pemesanan</a>
                <a class="btn btn-outline-forest" href="{{ route('layanan') }}">Pesan lagi</a>
            </div>
        </div>
    </div>
</div>
@endsection
