@extends('layouts.app')

@section('title', 'Catatan ' . $res['nama_hewan'] . ' - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    <a href="{{ route('riwayat') }}" class="d-inline-block mb-3">Kembali ke riwayat</a>
    <h1 class="judul-halaman">Kabar {{ $res['nama_hewan'] }}</h1>
    <p class="text-muted mb-4">
        {{ $layanan['nama'] ?? '-' }} &middot; {{ $t->tanggal($res['tgl_masuk']) }} sampai {{ $t->tanggal($res['tgl_keluar']) }}
    </p>

    @if ($catatan)
        <ul class="lini-masa">
            @foreach ($catatan as $c)
                <li>
                    <span class="waktu">{{ $t->tanggal($c['created_at'], true) }}</span>
                    <span class="st {{ $t->kelasKondisi($c['kondisi']) }}">{{ $c['kondisi'] }}</span>
                    <p class="teks">{!! nl2br(e($c['catatan'])) !!}</p>
                </li>
            @endforeach
        </ul>
    @else
        <div class="kartu-tabel kosong">
            <span class="emoji">📝</span>
            Belum ada catatan. Selama {{ $res['nama_hewan'] }} menginap, pengelola akan menulis kondisinya di sini.
        </div>
    @endif
</div>
@endsection
