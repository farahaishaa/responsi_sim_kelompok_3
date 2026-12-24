<?php

namespace App\Services;

/**
 * SIMULASI "Sistem Pembayaran Eksternal" (aktor ketiga pada use case diagram).
 *
 * Pada sistem sungguhan, kelas ini memanggil API payment gateway (Midtrans, Xendit, dll).
 * Di sini kita hanya meniru responsnya.
 */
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
