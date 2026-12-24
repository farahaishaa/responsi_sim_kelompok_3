<?php

namespace App\Services;


class PembayaranSimulasi
{
    public const METODE = ['Transfer Bank', 'E-Wallet', 'QRIS'];

    public static function proses(string $metode, float $jumlah): array
    {
        if (!in_array($metode, self::METODE, true) || $jumlah <= 0) {
            return ['sukses' => false, 'pesan' => 'Pembayaran ditolak oleh sistem eksternal.'];
        }
        return [
            'sukses'   => true,
            'kode_ref' => 'PAY-' . strtoupper(substr(md5(uniqid('', true)), 0, 10)),
            'pesan'    => 'Pembayaran berhasil diproses.',
        ];
    }
}
