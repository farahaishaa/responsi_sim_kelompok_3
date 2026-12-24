@extends('layouts.app')

@section('title', 'Riwayat pemesanan - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    <h1 class="judul-halaman">Riwayat pemesanan</h1>
    <p class="text-muted mb-4">Semua pemesananmu, termasuk catatan kondisi hewan selama menginap.</p>

    <div class="kartu-tabel">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>#</th><th>Layanan</th><th>Hewan</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Catatan</th><th></th></tr>
                </thead>
                <tbody>
                @forelse ($data as $r)
                    <tr>
                        <td>{{ $r['id'] }}</td>
                        <td>{{ $layananById[$r['layanan_id']]['nama'] ?? '(layanan dihapus)' }}</td>
                        <td>{{ $r['nama_hewan'] }}</td>
                        <td>{{ $t->tanggal($r['tgl_masuk']) }} &ndash; {{ $t->tanggal($r['tgl_keluar']) }} <small class="text-muted">({{ $r['hari'] }} malam)</small></td>
                        <td>{{ $t->rupiah($r['total']) }}</td>
                        <td>
                            <span class="st {{ $t->kelasStatus($r['status']) }}">{{ $r['status'] }}</span>
                            @if (\App\Services\KuotaService::sedangMenginap($r))<div class="small text-muted mt-1">Sedang dititip</div>@endif
                        </td>
                        <td>
                            @if (in_array($r['status'], ['Lunas', 'Selesai'], true))
                                <a href="{{ route('catatan', ['id' => $r['id']]) }}">Lihat catatan ({{ $jmlCatatan[$r['id']] ?? 0 }})</a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if ($r['status'] === 'Menunggu Pembayaran')
                                <a class="btn btn-sm btn-primary" href="{{ route('bayar', ['id' => $r['id']]) }}">Bayar</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="kosong"><span class="emoji">🐾</span>Belum ada pemesanan. <a href="{{ route('layanan') }}">Pilih layanan pertamamu</a>.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
