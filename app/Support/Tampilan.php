<?php

namespace App\Support;

use App\Services\SheetClient;

/**
 * Pembantu tampilan untuk file Blade. Di view tersedia sebagai variabel $t
 * (dibagikan oleh middleware BagikanTampilan), contoh: {{ $t->rupiah($harga) }}.
 */
class Tampilan
{
    private const BULAN = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public function rupiah($n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }

    /** Format tanggal Indonesia, mis. "20 Des 2026" atau "20 Des 2026, 16.38". */
    public function tanggal(string $s, bool $denganJam = false): string
    {
        $t = strtotime($s);
        if (!$t) {
            return $s;
        }
        $out = date('j', $t) . ' ' . self::BULAN[(int) date('n', $t)] . ' ' . date('Y', $t);
        return $denganJam ? $out . ', ' . date('H.i', $t) : $out;
    }

    public function emoji(string $jenis): string
    {
        return ['Kucing' => '🐱', 'Anjing' => '🐶', 'Kelinci' => '🐰'][$jenis] ?? '🐾';
    }

    /** Gambar pengganti (SVG) bila layanan belum punya foto atau URL fotonya rusak. */
    public function placeholder(string $jenis): string
    {
        $warna = [
            'Kucing'  => ['#FFE7A8', '#FFF6DC'],
            'Anjing'  => ['#BFE3DE', '#E3F3F0'],
            'Kelinci' => ['#F6D3DD', '#FCEBF0'],
        ][$jenis] ?? ['#D9E4DF', '#EEF3F1'];

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300">'
            . '<rect width="400" height="300" fill="' . $warna[0] . '"/>'
            . '<circle cx="200" cy="150" r="96" fill="' . $warna[1] . '"/>'
            . '<text x="200" y="188" font-size="110" text-anchor="middle">' . $this->emoji($jenis) . '</text>'
            . '</svg>';
        return 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
    }

    /** Sumber gambar layanan: URL foto bila valid, selain itu gambar pengganti. */
    public function fotoSrc(array $l): string
    {
        $url = trim($l['foto_url'] ?? '');
        return preg_match('#^https?://#i', $url) ? $url : $this->placeholder($l['jenis_hewan'] ?? 'Lainnya');
    }

    public function kelasStatus(string $status): string
    {
        return [
            'Menunggu Pembayaran' => 'st-menunggu',
            'Lunas'               => 'st-lunas',
            'Selesai'             => 'st-selesai',
            'Dibatalkan'          => 'st-batal',
        ][$status] ?? 'st-selesai';
    }

    /** Pilihan kondisi hewan pada catatan harian: [nama => kelas badge]. */
    public function daftarKondisi(): array
    {
        return [
            'Sehat & Aktif'      => 'st-lunas',
            'Kurang Nafsu Makan' => 'st-menunggu',
            'Perlu Perhatian'    => 'st-batal',
            'Sudah Dicek Dokter' => 'st-dokter',
        ];
    }

    public function kelasKondisi(string $kondisi): string
    {
        return $this->daftarKondisi()[$kondisi] ?? 'st-selesai';
    }

    /** Jumlah catatan per reservasi: [reservasi_id => jumlah]. */
    public function hitungCatatan(array $catatan): array
    {
        $n = [];
        foreach ($catatan as $c) {
            $n[$c['reservasi_id']] = ($n[$c['reservasi_id']] ?? 0) + 1;
        }
        return $n;
    }

    public function sheetError(): ?string
    {
        return SheetClient::lastError();
    }
}
