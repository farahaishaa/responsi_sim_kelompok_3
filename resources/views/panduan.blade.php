@extends('layouts.app')

@section('title', 'Panduan Penitipan - ' . config('petcare.nama'))

@section('content')
@php
    // Kalkulator biaya dihitung di server dari isian form
    $pilihan = collect($layanan)->firstWhere('id', request('layanan')) ?? collect($layanan)->first();
    $lama = min(60, max(1, (int) request('hari', 3)));
@endphp
<div class="container halaman">
    <h1 class="judul-halaman">Panduan penitipan</h1>
    <p class="sub-bagian">Semua yang perlu kamu siapkan sebelum menitipkan hewan.</p>

    <div class="row g-3 mb-5">
        @foreach ([
            ['Yang dibawa', 'Makanan yang biasa dimakan, obat bila ada, dan satu mainan atau selimut kesayangan.'],
            ['Syarat kesehatan', 'Hewan dalam keadaan sehat, bebas kutu, dan membawa catatan vaksin.'],
            ['Antar dan jemput', 'Datang pada jam buka. Kabari kami bila jadwal jemput berubah.'],
        ] as [$judul, $isi])
            <div class="col-md-4">
                <div class="kartu-info">
                    <h2 class="h5">{{ $judul }}</h2>
                    <p class="mb-0">{{ $isi }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <h2 class="judul-bagian" id="hitung">Hitung perkiraan biaya</h2>
    @if ($pilihan)
        <form method="get" action="{{ route('panduan') }}#hitung" class="row g-3 align-items-end mb-3">
            <div class="col-md-5">
                <label class="form-label" for="hitung-layanan">Layanan</label>
                <select class="form-select" id="hitung-layanan" name="layanan">
                    @foreach ($layanan as $l)
                        <option value="{{ $l['id'] }}" @selected($l['id'] == $pilihan['id'])>{{ $l['nama'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="hitung-hari">Lama titip (hari)</label>
                <input class="form-control" type="number" id="hitung-hari" name="hari" min="1" max="60" value="{{ $lama }}">
            </div>
            <div class="col-md-4"><button class="btn btn-primary">Hitung</button></div>
        </form>
        <div class="hasil-hitung mb-5">{{ $t->rupiah($pilihan['harga_per_hari'] * $lama) }}</div>
    @else
        <p class="alert alert-warning mb-5">Daftar layanan belum tersedia, jadi kalkulator belum bisa dipakai.</p>
    @endif

    <h2 class="judul-bagian">Pertanyaan yang sering diajukan</h2>
    @foreach ([
        'Bagaimana cara memesan?' => 'Buat akun, pilih layanan dan tanggal, isi nama hewan, lalu lakukan pembayaran.',
        'Bagaimana saya tahu kondisi hewan saya?' => 'Buka menu riwayat pemesanan, lalu lihat catatan harian yang ditulis pengelola.',
        'Metode pembayaran apa saja?' => 'Transfer bank, e-wallet, dan QRIS (simulasi).',
    ] as $tanya => $jawab)
        <details class="card card-body mb-2">
            <summary class="fw-bold">{{ $tanya }}</summary>
            <p class="mb-0 mt-2">{{ $jawab }}</p>
        </details>
    @endforeach
</div>
@endsection