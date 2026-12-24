@extends('layouts.app')

@section('title', 'Dashboard - ' . config('petcare.nama'))

@section('content')
<div class="container halaman">
    <h1 class="judul-halaman">Dashboard</h1>
    <p class="text-muted mb-4">{{ $t->tanggal($hariIni) }}</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat"><div class="stat-label">Total pemesanan</div><div class="stat-nilai">{{ $totalReservasi }}</div></div></div>
        <div class="col-md-4"><div class="stat"><div class="stat-label">Hewan sedang dititip</div><div class="stat-nilai">{{ $sedangDititip }}</div></div></div>
        <div class="col-md-4"><div class="stat"><div class="stat-label">Pendapatan (lunas)</div><div class="stat-nilai">{{ $t->rupiah($pendapatan) }}</div></div></div>
    </div>

    {{-- Grafik dibuat hanya dengan HTML dan CSS, tanpa JavaScript --}}
    @php
        $maksUang  = max(1, ...array_values(array_column($bulan, 'uang')));
        $maksJenis = max(1, ...array_values($jenis ?: [1]));
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <section class="kartu-grafik">
                <h2>Pendapatan 6 bulan terakhir</h2>
                <p class="ket">Reservasi lunas dan selesai, menurut bulan pemesanan</p>
                <div class="grafik-tegak">
                    @foreach ($bulan as $b)
                        <div class="kolom">
                            <span class="nilai-kolom">{{ $b['uang'] > 0 ? number_format($b['uang'] / 1000, 0, ',', '.') . ' rb' : '0' }}</span>
                            <div class="jalur">
                                <div class="batang" style="height: {{ round($b['uang'] / $maksUang * 100, 1) }}%" title="{{ $t->rupiah($b['uang']) }} dari {{ $b['jumlah'] }} pemesanan"></div>
                            </div>
                            <span class="label-kolom">{{ $b['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="kartu-grafik">
                <h2>Pemesanan per jenis hewan</h2>
                <p class="ket">Tidak termasuk yang dibatalkan</p>
                @forelse ($jenis as $j => $n)
                    <div class="grafik-baris">
                        <span>{{ $t->emoji($j) }} {{ $j }}</span>
                        <div class="jalur"><div class="batang" style="width: {{ round($n / $maksJenis * 100, 1) }}%"></div></div>
                        <b>{{ $n }}</b>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada pemesanan.</p>
                @endforelse
            </section>
        </div>
    </div>

    <section class="kartu-grafik">
        <h2>Reservasi hari ini</h2>
        <p class="ket">Hewan yang masuk, keluar, atau sedang menginap</p>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Keterangan</th><th>Hewan</th><th>Pemilik</th><th>Layanan</th><th></th></tr></thead>
                <tbody>
                @forelse ($hariIniRows as $r)
                    <tr>
                        <td><span class="st {{ $r['_ket'][1] }}">{{ $r['_ket'][0] }}</span></td>
                        <td>{{ $r['nama_hewan'] }}</td>
                        <td>{{ $usersById[$r['user_id']]['nama'] ?? '-' }}</td>
                        <td>{{ $layananById[$r['layanan_id']]['nama'] ?? '-' }}</td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary text-nowrap" href="{{ route('admin.catatan.detail', ['id' => $r['id']]) }}">Tulis catatan</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="kosong">Tidak ada hewan yang masuk, keluar, atau menginap hari ini.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection