@extends('layouts.app')

@section('title', 'Catatan hewan - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    <h1 class="judul-halaman">Catatan hewan</h1>
    <p class="text-muted mb-4">Pilih hewan untuk menulis kondisi hari ini. Hanya pemesanan berstatus Lunas yang muncul di sini.</p>

    <div class="row g-3">
        @forelse ($aktif as $r)
            <div class="col-md-6 col-lg-4">
                <div class="card card-body h-100">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h2 class="h5 mb-1">{{ $r['nama_hewan'] }}</h2>
                        @if (\App\Services\KuotaService::sedangMenginap($r))<span class="st st-lunas">Sedang menginap</span>@endif
                    </div>
                    <p class="text-muted small mb-2">
                        {{ $usersById[$r['user_id']]['nama'] ?? '-' }} &middot; {{ $layananById[$r['layanan_id']]['nama'] ?? '-' }}<br>
                        {{ $t->tanggal($r['tgl_masuk']) }} &ndash; {{ $t->tanggal($r['tgl_keluar']) }}
                    </p>
                    <div class="mb-3 flex-grow-1">
                        @if (isset($terakhir[$r['id']]))
                            <span class="st {{ $t->kelasKondisi($terakhir[$r['id']]['kondisi']) }}">{{ $terakhir[$r['id']]['kondisi'] }}</span>
                            <span class="small text-muted">{{ $t->tanggal($terakhir[$r['id']]['created_at'], true) }}</span>
                        @else
                            <span class="small text-muted">Belum ada catatan</span>
                        @endif
                    </div>
                    <a class="btn btn-outline-primary" href="{{ route('admin.catatan.detail', ['id' => $r['id']]) }}">Tulis catatan ({{ $jmlCatatan[$r['id']] ?? 0 }})</a>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="kartu-tabel kosong"><span class="emoji">🌿</span>Belum ada pemesanan lunas. Catatan bisa ditulis setelah pemilik membayar.</div></div>
        @endforelse
    </div>
</div>
@endsection
