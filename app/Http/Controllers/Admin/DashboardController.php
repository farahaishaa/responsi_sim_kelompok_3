<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\PetcareController;
use App\Services\KuotaService;
use App\Support\Tampilan;

/** Dashboard admin: ringkasan, grafik, dan daftar reservasi hari ini. */
class DashboardController extends PetcareController
{
    public function index()
    {
        $t           = new Tampilan();
        $reservasi   = $this->sheet()->list('Reservasi');
        $layananById = $this->sheet()->byId('Layanan');
        $usersById   = $this->sheet()->byId('Users');
        $hariIni     = date('Y-m-d');

        /* ---- Angka ringkas ---- */
        $menunggu = 0;
        $pendapatan = 0.0;
        $sedangDititip = 0;
        foreach ($reservasi as $r) {
            if ($r['status'] === 'Menunggu Pembayaran') { $menunggu++; }
            if (in_array($r['status'], ['Lunas', 'Selesai'], true)) { $pendapatan += (float) $r['total']; }
            if (KuotaService::sedangMenginap($r, $hariIni)) { $sedangDititip++; }
        }

        /* ---- Enam bulan terakhir (reservasi yang sudah dibayar) ---- */
        $bulan = [];
        for ($i = 5; $i >= 0; $i--) {
            $kunci = date('Y-m', strtotime("first day of -$i month"));
            $bulan[$kunci] = [
                'label'  => preg_replace('/^\d+ /', '', $t->tanggal($kunci . '-01')),
                'jumlah' => 0,
                'uang'   => 0.0,
            ];
        }
        foreach ($reservasi as $r) {
            $k = substr($r['created_at'], 0, 7);
            if (isset($bulan[$k]) && in_array($r['status'], ['Lunas', 'Selesai'], true)) {
                $bulan[$k]['jumlah']++;
                $bulan[$k]['uang'] += (float) $r['total'];
            }
        }

        /* ---- Komposisi jenis hewan (pemesanan yang tidak dibatalkan) ---- */
        $jenis = [];
        foreach ($reservasi as $r) {
            if ($r['status'] === 'Dibatalkan') { continue; }
            $j = $layananById[$r['layanan_id']]['jenis_hewan'] ?? 'Lainnya';
            $jenis[$j] = ($jenis[$j] ?? 0) + 1;
        }
        arsort($jenis);

        /* ---- Reservasi hari ini ---- */
        $hariIniRows = [];
        foreach ($reservasi as $r) {
            if ($r['status'] !== 'Lunas') { continue; }
            if ($r['tgl_masuk'] === $hariIni)      { $r['_ket'] = ['Masuk hari ini', 'st-menunggu', 1]; }
            elseif ($r['tgl_keluar'] === $hariIni) { $r['_ket'] = ['Keluar hari ini', 'st-selesai', 2]; }
            elseif ($r['tgl_masuk'] < $hariIni && $hariIni < $r['tgl_keluar']) { $r['_ket'] = ['Sedang menginap', 'st-lunas', 3]; }
            else { continue; }
            $hariIniRows[] = $r;
        }
        usort($hariIniRows, fn($a, $b) => $a['_ket'][2] <=> $b['_ket'][2]);

        return view('admin.dashboard', [
            'hariIni'        => $hariIni,
            'totalReservasi' => count($reservasi),
            'menunggu'       => $menunggu,
            'sedangDititip'  => $sedangDititip,
            'pendapatan'     => $pendapatan,
            'bulan'          => $bulan,
            'jenis'          => $jenis,
            'hariIniRows'    => $hariIniRows,
            'layananById'    => $layananById,
            'usersById'      => $usersById,
            'dataJs'         => [
                'bulan'      => array_column($bulan, 'label'),
                'reservasi'  => array_column($bulan, 'jumlah'),
                'pendapatan' => array_column($bulan, 'uang'),
                'jenis'      => ['label' => array_keys($jenis), 'nilai' => array_values($jenis)],
            ],
        ]);
    }
}
