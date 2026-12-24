@extends('layouts.app')

@section('title', 'Kelola layanan - ' . config('petcare.nama'))

@section('content')
@php
    // Form dibuka lewat alamat: ?tambah=1 atau ?ubah=ID
    $edit = collect($layanan)->firstWhere('id', request('ubah'));
    $buka = $edit || request()->has('tambah');
@endphp
<div class="container halaman">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="judul-halaman">Kelola layanan</h1>
            <p class="text-muted mb-0">Tambah, ubah, atau hapus pilihan kandang yang tampil di situs.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.layanan', ['tambah' => 1]) }}">Tambah layanan</a>
    </div>

    @if ($buka)
        <form method="post" action="{{ route('admin.layanan.simpan') }}" class="card card-body mb-4">
            @csrf
            <input type="hidden" name="aksi" value="{{ $edit ? 'ubah' : 'tambah' }}">
            <input type="hidden" name="id" value="{{ $edit['id'] ?? '' }}">
            <h2 class="h5 mb-3">{{ $edit ? 'Ubah layanan' : 'Tambah layanan' }}</h2>
            <div class="card-body-isi">
                <div class="mb-3">
                    <label class="form-label" for="f_nama">Nama layanan</label>
                    <input name="nama" id="f_nama" class="form-control" value="{{ old('nama', $edit['nama'] ?? '') }}" placeholder="Contoh: Cat Hotel Standar" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="f_jenis">Jenis hewan</label>
                    <select name="jenis_hewan" id="f_jenis" class="form-select">
                        @foreach (['Kucing', 'Anjing', 'Kelinci', 'Lainnya'] as $j)
                            <option @selected(old('jenis_hewan', $edit['jenis_hewan'] ?? 'Kucing') === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="f_deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" id="f_deskripsi" class="form-control" rows="2">{{ old('deskripsi', $edit['deskripsi'] ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="f_foto">URL foto (opsional)</label>
                    <input type="url" name="foto_url" id="f_foto" class="form-control" value="{{ old('foto_url', $edit['foto_url'] ?? '') }}" placeholder="https://...">
                    <div class="form-text">Salin alamat gambar dari internet. Bila kosong, tampil gambar bawaan sesuai jenis hewan.</div>
                </div>
                <div class="row">
                    <div class="col-7 mb-3">
                        <label class="form-label" for="f_harga">Harga per hari (Rp)</label>
                        <input type="number" name="harga_per_hari" id="f_harga" class="form-control" min="1000" value="{{ old('harga_per_hari', $edit['harga_per_hari'] ?? '') }}" required>
                    </div>
                    <div class="col-5 mb-3">
                        <label class="form-label" for="f_kuota">Jumlah kandang</label>
                        <input type="number" name="kuota" id="f_kuota" class="form-control" min="1" value="{{ old('kuota', $edit['kuota'] ?? 1) }}" required>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a class="btn btn-outline-forest" href="{{ route('admin.layanan') }}">Batal</a>
            </div>
        </form>
    @endif

    <div class="kartu-tabel">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Foto</th><th>Nama</th><th>Jenis</th><th>Harga / hari</th><th>Kandang</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($layanan as $l)
                    <tr>
                        <td>@include('partials.foto', ['l' => $l, 'kelas' => 'thumb-layanan', 'alt' => ''])</td>
                        <td><strong>{{ $l['nama'] }}</strong><br><small class="text-muted">{{ $l['deskripsi'] }}</small></td>
                        <td>{{ $t->emoji($l['jenis_hewan']) }} {{ $l['jenis_hewan'] }}</td>
                        <td>{{ $t->rupiah($l['harga_per_hari']) }}</td>
                        <td>{{ $l['kuota'] }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.layanan', ['ubah' => $l['id']]) }}">Ubah</a>
                            <details class="d-inline-block align-middle">
                                <summary class="btn btn-sm btn-outline-danger">Hapus</summary>
                                <form method="post" action="{{ route('admin.layanan.simpan') }}" class="mt-1">
                                    @csrf
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="{{ $l['id'] }}">
                                    <button class="btn btn-sm btn-primary">Ya, hapus</button>
                                </form>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="kosong"><span class="emoji">🏠</span>Belum ada layanan. Klik "Tambah layanan" untuk membuat yang pertama.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection