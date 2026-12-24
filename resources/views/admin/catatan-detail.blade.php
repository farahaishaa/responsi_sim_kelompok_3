@extends('layouts.app')

@section('title', 'Catatan ' . $res['nama_hewan'] . ' - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    <a href="{{ route('admin.catatan') }}" class="d-inline-block mb-3">Semua hewan</a>
    <h1 class="judul-halaman">{{ $res['nama_hewan'] }}</h1>
    <p class="text-muted mb-4">
        Pemilik: {{ $usersById[$res['user_id']]['nama'] ?? '-' }} &middot;
        {{ $layananById[$res['layanan_id']]['nama'] ?? '-' }} &middot;
        {{ $t->tanggal($res['tgl_masuk']) }} sampai {{ $t->tanggal($res['tgl_keluar']) }}
    </p>

    <div class="row g-4">
        <div class="col-lg-5">
            @if ($bisaMenulis)
                <form method="post" action="{{ route('admin.catatan.simpan', ['id' => $res['id']]) }}" class="card card-body">
                    @csrf
                    <h2 class="h5 mb-3">Tulis catatan hari ini</h2>
                    <div class="mb-3">
                        <label class="form-label" for="kondisi">Kondisi</label>
                        <select id="kondisi" name="kondisi" class="form-select" required>
                            @foreach (array_keys($t->daftarKondisi()) as $k)<option>{{ $k }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="catatan">Catatan</label>
                        <textarea id="catatan" name="catatan" class="form-control" rows="4" maxlength="500" placeholder="Contoh: Makan habis dua kali, aktif bermain sore tadi." required></textarea>
                        <div class="form-text">Pemilik langsung bisa membaca catatan ini.</div>
                    </div>
                    <button class="btn btn-primary">Simpan catatan</button>
                </form>
            @else
                <div class="alert alert-info">Pemesanan ini berstatus {{ $res['status'] }}, jadi catatan baru tidak bisa ditambahkan.</div>
            @endif
        </div>
        <div class="col-lg-7">
            <h2 class="h5 mb-3">Riwayat catatan</h2>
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
                <div class="kartu-tabel kosong"><span class="emoji">📝</span>Belum ada catatan untuk {{ $res['nama_hewan'] }}.</div>
            @endif
        </div>
    </div>
</div>
@endsection
