@extends('layouts.app')

@section('title', 'Reservasi - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="judul-halaman">Laporan reservasi</h1>
            <p class="text-muted mb-0">{{ count($reservasi) }} dari {{ $jumlahSemua }} pemesanan{{ $filter ? ' dengan status ' . $filter : '' }}.</p>
        </div>
        <form method="get" action="{{ route('admin.reservasi') }}" class="d-flex gap-2">
            <select name="status" class="form-select" aria-label="Filter status">
                <option value="">Semua status</option>
                @foreach ($statusList as $s)
                    <option @selected($filter === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Terapkan</button>
        </form>
    </div>

    <div class="kartu-tabel">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>#</th><th>Pemilik</th><th>Layanan</th><th>Hewan</th><th>Tanggal</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($reservasi as $r)
                    <tr>
                        <td>{{ $r['id'] }}</td>
                        <td>{{ $usersById[$r['user_id']]['nama'] ?? '-' }}</td>
                        <td>{{ $layananById[$r['layanan_id']]['nama'] ?? '(layanan dihapus)' }}</td>
                        <td>{{ $r['nama_hewan'] }}</td>
                        <td>{{ $t->tanggal($r['tgl_masuk']) }} &ndash; {{ $t->tanggal($r['tgl_keluar']) }}</td>
                        <td>{{ $t->rupiah($r['total']) }}</td>
                        <td><span class="st {{ $t->kelasStatus($r['status']) }}">{{ $r['status'] }}</span></td>
                        <td class="text-end text-nowrap">
                            @if ($r['status'] === 'Lunas')
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.catatan.detail', ['id' => $r['id']]) }}">Catatan ({{ $jmlCatatan[$r['id']] ?? 0 }})</a>
                                <form method="post" action="{{ route('admin.reservasi.status') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $r['id'] }}">
                                    <input type="hidden" name="filter" value="{{ $filter }}">
                                    <button name="status" value="Selesai" class="btn btn-sm btn-outline-success">Tandai selesai</button>
                                </form>
                            @endif
                            @if (in_array($r['status'], ['Menunggu Pembayaran', 'Lunas'], true))
                                <details class="d-inline-block align-middle">
                                    <summary class="btn btn-sm btn-outline-danger">Batalkan</summary>
                                    <form method="post" action="{{ route('admin.reservasi.status') }}" class="mt-1">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $r['id'] }}">
                                        <input type="hidden" name="filter" value="{{ $filter }}">
                                        <button name="status" value="Dibatalkan" class="btn btn-sm btn-primary">Ya, batalkan</button>
                                    </form>
                                </details>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="kosong"><span class="emoji">📋</span>Tidak ada pemesanan{{ $filter ? ' dengan status ini' : '' }}.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection