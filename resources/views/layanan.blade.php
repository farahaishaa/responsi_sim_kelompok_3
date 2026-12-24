@extends('layouts.app')

@section('title', 'Layanan - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    @include('partials.stepper', ['aktif' => 1])
    <h1 class="judul-halaman">Pilih layanan penitipan</h1>
    <p class="text-muted mb-4">Atur tanggal menginap untuk melihat sisa kandang.</p>

    <form class="card card-body mb-4" method="get" action="{{ route('layanan') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label" for="jenis">Jenis hewan</label>
                <select id="jenis" name="jenis" class="form-select">
                    <option value="">Semua</option>
                    @foreach (['Kucing', 'Anjing', 'Kelinci', 'Lainnya'] as $j)
                        <option value="{{ $j }}" @selected($jenis === $j)>{{ $t->emoji($j) }} {{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="masuk">Tanggal masuk</label>
                <input type="date" id="masuk" name="masuk" class="form-control" value="{{ $masuk }}" min="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="keluar">Tanggal keluar</label>
                <input type="date" id="keluar" name="keluar" class="form-control" value="{{ $keluar }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1">Cari</button>
                <a class="btn btn-outline-forest" href="{{ route('layanan') }}">Atur ulang</a>
            </div>
        </div>
    </form>

    @if ($galat)<div class="alert alert-warning">{{ $galat }} Hasil di bawah memakai tanggal bawaan.</div>@endif

    <p class="text-muted">{{ count($kartu) }} layanan untuk {{ $t->tanggal($masuk) }} sampai {{ $t->tanggal($keluar) }} ({{ $malam }} malam).</p>

    <div class="row g-3">
        @forelse ($kartu as $k)
            @php $l = $k['l']; $sisa = $k['sisa']; @endphp
            <div class="col-md-6 col-lg-4">
                <article class="kartu-layanan">
                    @include('partials.foto', ['l' => $l, 'kelas' => 'foto', 'alt' => $l['nama']])
                    <div class="isi">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <span class="st st-jenis">{{ $t->emoji($l['jenis_hewan']) }} {{ $l['jenis_hewan'] }}</span>
                            @if ($sisa > 0)
                                <span class="st st-lunas">Sisa {{ $sisa }} kandang</span>
                            @else
                                <span class="st st-batal">Penuh</span>
                            @endif
                        </div>
                        <h3>{{ $l['nama'] }}</h3>
                        <p class="deskripsi">{{ $l['deskripsi'] }}</p>
                        <div class="harga mb-3">{{ $t->rupiah($l['harga_per_hari']) }} <small>/ hari</small></div>
                        @if ($sisa > 0 && !$galat)
                            <a class="btn btn-primary" href="{{ route('pesan', ['id' => $l['id'], 'masuk' => $masuk, 'keluar' => $keluar]) }}">Pesan layanan ini</a>
                        @elseif ($sisa > 0)
                            <a class="btn btn-primary" href="{{ route('pesan', ['id' => $l['id']]) }}">Pesan layanan ini</a>
                        @else
                            <a class="btn btn-outline-primary" href="{{ route('pesan', ['id' => $l['id']]) }}">Lihat tanggal penuh</a>
                        @endif
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="kartu-tabel kosong"><span class="emoji">🔍</span>Tidak ada layanan untuk jenis hewan itu. Coba pilih "Semua".</div></div>
        @endforelse
    </div>
</div>
@endsection
