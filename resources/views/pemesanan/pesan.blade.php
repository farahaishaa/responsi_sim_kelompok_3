@extends('layouts.app')

@section('title', 'Pesan ' . $layanan['nama'] . ' - ' . config('petcare.nama'))

@section('content')
@php
    // Tanggal penuh yang belum lewat
    $penuh = collect($dataJs['penuh'] ?? [])->filter(fn ($tgl) => $tgl >= date('Y-m-d'))->sort();
@endphp
<div class="container halaman">
    @include('partials.stepper', ['aktif' => 2])
    <div class="row g-4">
        <div class="col-lg-7">
            <h1 class="judul-halaman">Isi data pemesanan</h1>
            <p class="text-muted mb-4">Pilih tanggal masuk dan tanggal keluar. Lama titip maksimal {{ $dataJs['maksHari'] }} hari.</p>
            @if (session('galat'))<div class="alert alert-danger">{{ session('galat') }}</div>@endif

            @if ($penuh->isNotEmpty())
                <div class="alert alert-warning">
                    <strong>Kandang penuh pada:</strong>
                    @foreach ($penuh as $tgl)
                        <span class="st st-batal">{{ $t->tanggal($tgl) }}</span>
                    @endforeach
                </div>
            @endif

            <form method="post" action="{{ route('pesan.simpan', ['id' => $layanan['id']]) }}" class="card card-body">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="nama_hewan">Nama hewan</label>
                    <input id="nama_hewan" name="nama_hewan" class="form-control" value="{{ old('nama_hewan', request('nama_hewan')) }}" placeholder="Contoh: Mochi" required>
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="tgl_masuk">Tanggal masuk</label>
                        <input type="date" id="tgl_masuk" name="tgl_masuk" class="form-control"
                               min="{{ date('Y-m-d') }}" value="{{ old('tgl_masuk', $dataJs['masuk'] ?? '') }}" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="tgl_keluar">Tanggal keluar</label>
                        <input type="date" id="tgl_keluar" name="tgl_keluar" class="form-control"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('tgl_keluar', $dataJs['keluar'] ?? '') }}" required>
                    </div>
                </div>
                <div class="alert alert-secondary">
                    Harga {{ $t->rupiah($layanan['harga_per_hari']) }} per hari. Total biaya tampil di halaman berikutnya.
                </div>
                <button class="btn btn-primary">Pesan dan lanjut bayar</button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="kartu-layanan">
                @include('partials.foto', ['l' => $layanan, 'kelas' => 'foto', 'alt' => $layanan['nama']])
                <div class="isi">
                    <span class="st st-jenis align-self-start">{{ $t->emoji($layanan['jenis_hewan']) }} {{ $layanan['jenis_hewan'] }}</span>
                    <h2 class="h4 mt-2">{{ $layanan['nama'] }}</h2>
                    <p class="deskripsi">{{ $layanan['deskripsi'] }}</p>
                    <div class="harga">{{ $t->rupiah($layanan['harga_per_hari']) }} <small>/ hari</small></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection