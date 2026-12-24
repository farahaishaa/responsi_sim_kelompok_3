@extends('layouts.app')

@section('title', config('petcare.nama') . ' - Penitipan hewan dengan kabar harian')

@section('content')
<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1>Pergi tenang, kabar hewanmu tetap sampai.</h1>
                <p class="lead">Titipkan kucing, anjing, atau kelinci di kandang yang bersih. Pengelola akan menulis catatan kondisi setiap hari, dan kamu bisa membacanya kapan saja!. Pesan Layanan Sekarang!</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-accent btn-lg" href="{{ route('layanan') }}">Lihat layanan</a>
                    @if ($pengguna && ($pengguna['role'] ?? '') !== 'admin')
                        <a class="btn btn-outline-forest btn-lg" href="{{ route('riwayat') }}">Riwayat pemesanan</a>
                    @elseif (!$pengguna)
                        <a class="btn btn-outline-forest btn-lg" href="{{ route('register') }}">Buat akun</a>
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <figure class="hero-media">
                    <img class="hero-foto" alt="Anjing bermain di pantai"
                         src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1000&q=70">
                    <figcaption class="kartu-kabar">
                        <div class="kabar-atas">
                            <span class="kabar-nama">Mochi, hari ke-3</span>
                            <span class="st st-lunas">Sehat &amp; Aktif</span>
                        </div>
                        <p class="kabar-isi">Makan habis dua kali dan main bola benang sore tadi.</p>
                        <span class="kabar-waktu">Contoh catatan harian</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan -->
<section class="bagian bagian-putih">
    <div class="container">
        <h2 class="judul-bagian">Yang kami jaga selama hewanmu menginap</h2>
        <p class="sub-bagian">Empat hal ini kami kerjakan setiap hari, bukan hanya saat ada yang bertanya.</p>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3"><div class="nilai"><h3>Kandang bersih</h3><p>Dibersihkan dua kali sehari dan disemprot pembersih aman hewan.</p></div></div>
            <div class="col-sm-6 col-lg-3"><div class="nilai"><h3>Dipantau kamera</h3><p>Area penitipan terpantau kamera sepanjang hari dan malam.</p></div></div>
            <div class="col-sm-6 col-lg-3"><div class="nilai"><h3>Dokter hewan siaga</h3><p>Bila hewanmu kurang sehat, dokter hewan mitra kami langsung memeriksa.</p></div></div>
            <div class="col-sm-6 col-lg-3"><div class="nilai"><h3>Catatan harian</h3><p>Nafsu makan, tingkah laku, dan kondisi hewanmu ditulis dan bisa kamu baca di sini.</p></div></div>
        </div>
    </div>
</section>

<!-- Layanan unggulan -->
<section class="bagian">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="judul-bagian">Pilihan kandang</h2>
                <p class="sub-bagian mb-0">Harga per hari. Sisa kandang bisa dicek sesuai tanggal menginap.</p>
            </div>
            <a class="btn btn-outline-primary" href="{{ route('layanan') }}">Semua layanan</a>
        </div>
        <div class="row g-3">
            @forelse ($unggulan as $l)
                <div class="col-md-6 col-lg-4">
                    <article class="kartu-layanan">
                        @include('partials.foto', ['l' => $l, 'kelas' => 'foto', 'alt' => $l['nama']])
                        <div class="isi">
                            <span class="st st-jenis align-self-start">{{ $t->emoji($l['jenis_hewan']) }} {{ $l['jenis_hewan'] }}</span>
                            <h3><a class="stretched-link text-decoration-none" style="color:inherit" href="{{ route('layanan', ['jenis' => $l['jenis_hewan']]) }}">{{ $l['nama'] }}</a></h3>
                            <p class="deskripsi">{{ $l['deskripsi'] }}</p>
                            <div class="harga">{{ $t->rupiah($l['harga_per_hari']) }} <small>/ hari</small></div>
                            <button type="button" class="btn btn-outline-primary btn-sm mt-3 align-self-start position-relative" style="z-index: 2" popovertarget="info-{{ $l['id'] }}">Lihat detail</button>
                        </div>
                    </article>
                    <div popover id="info-{{ $l['id'] }}" class="popup-kartu">
                        <h3>{{ $l['nama'] }}</h3>
                        <p>{{ $l['deskripsi'] }}</p>
                        <p><strong>{{ $t->rupiah($l['harga_per_hari']) }}</strong> / hari</p>
                        <div class="d-flex gap-2">
                            <a class="btn btn-primary" href="{{ route('layanan', ['jenis' => $l['jenis_hewan']]) }}">Lanjut pesan</a>
                            <button type="button" class="btn btn-outline-forest" popovertarget="info-{{ $l['id'] }}" popovertargetaction="hide">Tutup</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="kartu-tabel kosong"><span class="emoji">🐾</span>Layanan belum ditambahkan. Admin bisa menambahkannya dari menu Kelola layanan.</div></div>
            @endforelse
        </div>
    </div>
</section>

<!-- Cara kerja -->
<section class="bagian bagian-putih">
    <div class="container">
        <h2 class="judul-bagian">Cara menitipkan</h2>
        <p class="sub-bagian">Dari memilih kandang sampai membaca kabar pertama, semuanya bisa dari ponsel.</p>
        <ol class="langkah">
            <li><h3>Pilih layanan dan tanggal</h3><p>Cari kandang sesuai jenis hewan. Tanggal yang sudah penuh ditampilkan di atas form.</p></li>
            <li><h3>Isi data hewan</h3><p>Tulis nama hewanmu dan lihat total biaya sebelum memesan.</p></li>
            <li><h3>Bayar</h3><p>Pilih transfer bank, e-wallet, atau QRIS. Status langsung berubah menjadi lunas.</p></li>
            <li><h3>Baca kabar harian</h3><p>Selama menginap, catatan kondisi muncul di halaman riwayatmu.</p></li>
        </ol>
    </div>
</section>

<!-- Testimoni -->
<section class="bagian">
    <div class="container">
        <h2 class="judul-bagian">Kata para pemilik</h2>
        <p class="sub-bagian">Testimoni di bawah adalah contoh untuk keperluan demo proyek.</p>
        <div class="row g-4">
            <div class="col-md-4"><blockquote class="kutipan"><p>Waktu dinas keluar kota, saya tetap tahu Mochi makan dengan lahap. Catatannya detail.</p><footer>Rani, pemilik Mochi</footer></blockquote></div>
            <div class="col-md-4"><blockquote class="kutipan"><p>Bruno biasanya stres dititip. Di sini ada catatan dokter hewan juga, jadi saya lebih tenang.</p><footer>Dimas, pemilik Bruno</footer></blockquote></div>
            <div class="col-md-4"><blockquote class="kutipan"><p>Daftar tanggal penuhnya membantu. Saya langsung tahu tanggal mana yang masih kosong.</p><footer>Salsa, pemilik Choco</footer></blockquote></div>
        </div>
    </div>
</section>

<!-- Ajakan -->
<section class="pita-ajakan">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-md-8">
                <h2>Rencana berangkat sudah pasti?</h2>
                <p>Amankan kandang untuk hewanmu sebelum tanggalnya penuh.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a class="btn btn-accent btn-lg" href="{{ route('layanan') }}">Pesan penitipan</a>
            </div>
        </div>
    </div>
</section>
@endsection
