{{-- Foto layanan dengan gambar pengganti otomatis bila URL gagal dimuat. Variabel: $l, $kelas, $alt --}}
<img src="{{ $t->fotoSrc($l) }}" alt="{{ $alt ?? '' }}" class="{{ $kelas ?? '' }}" loading="lazy"
     style="background: url('{{ $t->placeholder($l['jenis_hewan'] ?? 'Lainnya') }}') center / cover">
