@extends('layouts.app')

@section('title', 'Konfirmasi pesanan - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    <h1 class="judul-halaman text-center">Cek dulu pesananmu</h1>
    <p class="sub-bagian text-center mx-auto">Pesanan baru disimpan setelah kamu menekan tombol konfirmasi.</p>

    <div class="row justify-content-center">
    <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <table class="ringkasan">
                        <tr><th>Layanan</th><td>{{ $layanan['nama'] }}</td></tr>
                        <tr><th>Nama hewan</th><td>{{ $namaHewan }}</td></tr>
                        <tr><th>Tanggal masuk</th><td>{{ date('d-m-Y', strtotime($masuk)) }}</td></tr>
                        <tr><th>Tanggal keluar</th><td>{{ date('d-m-Y', strtotime($keluar)) }}</td></tr>
                        <tr><th>Lama titip</th><td>{{ $hari }} hari</td></tr>
                        <tr><th>Total biaya</th><td class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</td></tr>
                    </table>

                    <form method="post" action="{{ route('pesan.simpan', ['id' => $layanan['id']]) }}" class="ringkasan-aksi">
                        @csrf
                        <input type="hidden" name="nama_hewan" value="{{ $namaHewan }}">
                        <input type="hidden" name="tgl_masuk" value="{{ $masuk }}">
                        <input type="hidden" name="tgl_keluar" value="{{ $keluar }}">
                        <button class="btn btn-accent btn-lg" name="konfirmasi" value="1">Konfirmasi pesanan</button>
                        <a class="btn btn-outline-primary btn-lg text-center" href="{{ route('pesan', ['id' => $layanan['id'], 'masuk' => $masuk, 'keluar' => $keluar, 'nama_hewan' => $namaHewan]) }}">Ubah data</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection