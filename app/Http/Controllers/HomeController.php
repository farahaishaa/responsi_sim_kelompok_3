<?php

namespace App\Http\Controllers;

use App\Services\KuotaService;
use Illuminate\Http\Request;

class HomeController extends PetcareController
{
    /** Beranda (landing page), terbuka untuk semua pengunjung. */
    public function beranda()
    {
        return view('beranda', [
            'unggulan' => array_slice($this->sheet()->list('Layanan'), 0, 3),
        ]);
    }

    /** Panduan penitipan: persiapan, tata tertib, FAQ, dan kalkulator biaya. */
    public function panduan()
    {
        return view('panduan', ['layanan' => $this->sheet()->list('Layanan')]);
    }

    /** Use case: Pencarian Layanan Penitipan (memesan butuh login). */
    public function layanan(Request $request)
    {
        $jenis  = (string) $request->query('jenis', '');
        $masuk  = (string) $request->query('masuk', date('Y-m-d'));
        $keluar = (string) $request->query('keluar', date('Y-m-d', strtotime('+3 days')));

        $galat = '';
        if (!KuotaService::tanggalValid($masuk) || !KuotaService::tanggalValid($keluar)) {
            $galat = 'Format tanggal tidak valid.';
        } elseif ($masuk < date('Y-m-d')) {
            $galat = 'Tanggal masuk tidak boleh di masa lalu.';
        } elseif ($keluar <= $masuk) {
            $galat = 'Tanggal keluar harus setelah tanggal masuk.';
        }
        if ($galat) { // tampilkan hasil untuk tanggal bawaan agar halaman tetap berguna
            $masuk  = date('Y-m-d');
            $keluar = date('Y-m-d', strtotime('+3 days'));
        }

        $layanan   = $this->sheet()->list('Layanan');
        $reservasi = $this->sheet()->list('Reservasi');
        if ($jenis !== '') {
            $layanan = array_values(array_filter($layanan, fn($l) => $l['jenis_hewan'] === $jenis));
        }

        $kartu = array_map(fn($l) => [
            'l'    => $l,
            'sisa' => KuotaService::sisaKuota($l, $masuk, $keluar, $reservasi),
        ], $layanan);

        return view('layanan', [
            'kartu'  => $kartu,
            'jenis'  => $jenis,
            'masuk'  => $masuk,
            'keluar' => $keluar,
            'malam'  => count(KuotaService::rentangMalam($masuk, $keluar)),
            'galat'  => $galat,
        ]);
    }
}
