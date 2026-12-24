<?php

namespace App\Services;

use DateTime;

/**
 * Logika ketersediaan kandang. Sengaja tidak bergantung pada framework.
 *
 * Satu "malam" = satu tanggal yang ditempati hewan. Reservasi 10-13 Des berarti
 * menempati malam 10, 11, dan 12 (tanggal keluar tidak dihitung).
 * Kuota layanan = jumlah kandang. Sebuah malam penuh bila jumlah hewan >= kuota.
 */
class KuotaService
{
    /** Cek format Y-m-d dan tanggalnya benar-benar ada (menolak 2026-02-31). */
    public static function tanggalValid(string $s): bool
    {
        $d = DateTime::createFromFormat('!Y-m-d', $s);
        return $d !== false && $d->format('Y-m-d') === $s;
    }

    /** Daftar tanggal [masuk, keluar). */
    public static function rentangMalam(string $masuk, string $keluar): array
    {
        if (!self::tanggalValid($masuk) || !self::tanggalValid($keluar)) {
            return [];
        }
        $d   = new DateTime($masuk);
        $end = new DateTime($keluar);
        $out = [];
        for ($i = 0; $d < $end && $i < 366; $i++) {
            $out[] = $d->format('Y-m-d');
            $d->modify('+1 day');
        }
        return $out;
    }

    /** Peta [tanggal => jumlah hewan menginap] untuk satu layanan (reservasi batal diabaikan). */
    public static function hunianPerMalam($layananId, array $reservasi): array
    {
        $peta = [];
        foreach ($reservasi as $r) {
            if ($r['layanan_id'] != $layananId || $r['status'] === 'Dibatalkan') {
                continue;
            }
            foreach (self::rentangMalam($r['tgl_masuk'], $r['tgl_keluar']) as $tgl) {
                $peta[$tgl] = ($peta[$tgl] ?? 0) + 1;
            }
        }
        return $peta;
    }

    /** Sisa kandang terkecil selama rentang menginap. */
    public static function sisaKuota(array $layanan, string $masuk, string $keluar, array $reservasi): int
    {
        $peta = self::hunianPerMalam($layanan['id'], $reservasi);
        $maks = 0;
        foreach (self::rentangMalam($masuk, $keluar) as $tgl) {
            $maks = max($maks, $peta[$tgl] ?? 0);
        }
        return max(0, (int) $layanan['kuota'] - $maks);
    }

    /** Tanggal (dari hari ini ke depan) yang kandangnya sudah penuh, untuk kalender. */
    public static function malamPenuh(array $layanan, array $reservasi): array
    {
        $kuota   = (int) $layanan['kuota'];
        $hariIni = date('Y-m-d');
        $penuh   = [];
        foreach (self::hunianPerMalam($layanan['id'], $reservasi) as $tgl => $n) {
            if ($n >= $kuota && $tgl >= $hariIni) {
                $penuh[] = $tgl;
            }
        }
        sort($penuh);
        return $penuh;
    }

    /** Lunas dan hewan sedang berada di penitipan pada tanggal tertentu. */
    public static function sedangMenginap(array $r, ?string $tanggal = null): bool
    {
        $tanggal = $tanggal ?? date('Y-m-d');
        return $r['status'] === 'Lunas' && $r['tgl_masuk'] <= $tanggal && $tanggal < $r['tgl_keluar'];
    }
}
