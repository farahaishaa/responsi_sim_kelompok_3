@extends('layouts.app')

@section('title', 'Pembayaran - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    @include('partials.stepper', ['aktif' => 3])
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h1 class="judul-halaman">Pembayaran pemesanan #{{ $res['id'] }}</h1>
            <p class="text-muted mb-4">Periksa rinciannya, lalu pilih metode pembayaran.</p>
            <div class="card card-body">
                <table class="table table-sm mb-3">
                    <tr><td>Layanan</td><td class="text-end">{{ $layanan['nama'] ?? '-' }}</td></tr>
                    <tr><td>Nama hewan</td><td class="text-end">{{ $res['nama_hewan'] }}</td></tr>
                    <tr><td>Tanggal</td><td class="text-end">{{ $t->tanggal($res['tgl_masuk']) }} sampai {{ $t->tanggal($res['tgl_keluar']) }} ({{ $res['hari'] }} malam)</td></tr>
                    <tr class="fw-bold"><td>Total</td><td class="text-end">{{ $t->rupiah($res['total']) }}</td></tr>
                </table>
                @if (session('galat'))<div class="alert alert-danger">{{ session('galat') }}</div>@endif
                <form method="post" action="{{ route('bayar.proses', ['id' => $res['id']]) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="metode">Metode pembayaran</label>
                        <select id="metode" name="metode" class="form-select" required>
                            <option value="">Pilih metode</option>
                            @foreach (\App\Services\PembayaranSimulasi::METODE as $m)
                                <option>{{ $m }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Pembayaran disimulasikan oleh "Sistem Pembayaran Eksternal".</div>
                    </div>
                    <button class="btn btn-primary w-100 mb-2">Bayar {{ $t->rupiah($res['total']) }}</button>
                    <details>
                        <summary class="btn btn-outline-danger w-100 text-center">Batalkan pemesanan</summary>
                        <p class="text-muted mt-2 mb-2">Yakin mau membatalkan pemesanan ini?</p>
                        <button name="batal" value="1" class="btn btn-primary w-100" formnovalidate>Ya, batalkan</button>
                    </details>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection