<?php

namespace App\Console\Commands;

use App\Services\SheetClient;
use Illuminate\Console\Command;

/**
 * php artisan petcare:seed          (hanya jika sheet Layanan masih kosong)
 * php artisan petcare:seed --force  (tambahkan walau sudah ada isinya)
 *
 * Foto memakai gambar dari Unsplash. Jika sebuah foto gagal dimuat, situs otomatis
 * menampilkan gambar bawaan, dan URL foto bisa diganti dari menu Kelola layanan.
 */
class PetcareSeed extends Command
{
    protected $signature = 'petcare:seed {--force : Tambahkan walau sheet Layanan sudah berisi}';
    protected $description = 'Isi sheet Layanan dengan data contoh untuk demo';

    public function handle(SheetClient $sheet): int
    {
        if ($sheet->list('Layanan') && !$this->option('force')) {
            $this->info('Sheet Layanan sudah berisi data. Pakai --force untuk tetap menambahkan.');
            return self::SUCCESS;
        }
        if (SheetClient::lastError()) {
            $this->error('Tidak bisa membaca spreadsheet: ' . SheetClient::lastError());
            return self::FAILURE;
        }

        $u = 'https://images.unsplash.com/';
        $contoh = [
            ['Cat Hotel Standar',     'Kucing',  35000, 6, 'Kandang 1 x 1 m dengan tempat tidur, pasir, dan mainan. Dibersihkan dua kali sehari.', $u . 'photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=800&q=70'],
            ['Cat Suite Premium AC',  'Kucing',  60000, 3, 'Kamar ber-AC dengan jendela, rak panjat, dan waktu bermain di luar kandang.', ''],
            ['Dog Kennel Reguler',    'Anjing',  55000, 4, 'Kandang luas untuk anjing kecil sampai sedang, dengan jadwal jalan pagi dan sore.', $u . 'photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=800&q=70'],
            ['Dog Villa dan Taman',   'Anjing',  95000, 2, 'Kamar pribadi dengan akses taman bermain dan pengawasan satu per satu.', ''],
            ['Rabbit Cottage',        'Kelinci', 30000, 4, 'Kandang tenang dengan rumput kering, sayur segar, dan area lari kecil.', $u . 'photo-1585110396000-c9ffd4e4b308?auto=format&fit=crop&w=800&q=70'],
            ['Penitipan Hewan Kecil', 'Lainnya', 20000, 6, 'Untuk hamster, burung, dan hewan kecil lain. Bawa kandang sendiri atau pakai punya kami.', ''],
        ];

        foreach ($contoh as [$nama, $jenis, $harga, $kuota, $desk, $foto]) {
            $r = $sheet->add('Layanan', [
                'nama' => $nama, 'jenis_hewan' => $jenis, 'deskripsi' => $desk,
                'harga_per_hari' => $harga, 'kuota' => $kuota, 'foto_url' => $foto,
            ]);
            if (!empty($r['ok'])) {
                $this->line("OK    $nama");
            } else {
                $this->error("GAGAL $nama - " . ($r['error'] ?? ''));
            }
        }
        return self::SUCCESS;
    }
}
