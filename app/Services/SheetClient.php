<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Klien untuk Google Apps Script (Google Spreadsheet sebagai database).
 *
 * Hasil list() disimpan sementara selama satu request supaya halaman yang membaca
 * sheet yang sama berkali-kali tidak memanggil Apps Script berulang. Cache dibuang
 * otomatis saat ada tambah/ubah/hapus pada sheet itu.
 */
class SheetClient
{
    /** @var array<string, array> cache per-request: [namaSheet => baris[]] */
    private static array $cache = [];

    private static ?string $galat = null;

    /** Lama data disimpan sebelum diambil ulang dari spreadsheet. */
    private const DETIK_SIMPAN = 60;

    /** Pesan error terakhir dari Apps Script (untuk ditampilkan di layout). */
    public static function lastError(): ?string
    {
        return self::$galat;
    }

    public function call(array $payload): array
    {
        $url = (string) config('petcare.sheet_url');
        if ($url === '') {
            return $this->gagal('PETCARE_SHEET_URL belum diisi di file .env.');
        }

        $payload['token'] = config('petcare.sheet_token');
        $percobaan = ($payload['action'] ?? '') === 'list' ? 2 : 1; // baca boleh diulang sekali

        $respon = null;
        $pesanGalat = '';
        for ($i = 0; $i < $percobaan && $respon === null; $i++) {
            try {
                // Apps Script membalas dengan redirect 302; Guzzle mengikutinya (POST menjadi GET).
                $respon = Http::timeout(30)->asJson()->post($url, $payload);
            } catch (\Throwable $e) {
                $pesanGalat = $e->getMessage();
            }
        }
        if ($respon === null) {
            return $this->gagal('Koneksi ke Apps Script gagal: ' . $pesanGalat);
        }

        $json = $respon->json();
        if (!is_array($json)) {
            return $this->gagal('Respon Apps Script tidak valid. Pastikan Web App di-deploy dengan akses "Anyone" '
                . 'dan PETCARE_SHEET_URL berakhiran /exec.');
        }
        if (empty($json['ok'])) {
            self::$galat = $json['error'] ?? 'Apps Script mengembalikan error.';
        }
        return $json;
    }

    private function gagal(string $pesan): array
    {
        self::$galat = $pesan;
        return ['ok' => false, 'error' => $pesan];
    }

    /** Ambil semua baris sebuah sheet sebagai array asosiatif. */
    public function list(string $sheet): array
    {
        if (isset(self::$cache[$sheet])) {
            return self::$cache[$sheet];
        }
        // Simpanan antar halaman, supaya tidak selalu memanggil Google
        $tersimpan = Cache::get("sheet.$sheet");
        if ($tersimpan !== null) {
            return self::$cache[$sheet] = $tersimpan;
        }
        $r = $this->call(['action' => 'list', 'sheet' => $sheet]);
        if (empty($r['ok'])) {
            return []; // tidak di-cache supaya request berikutnya mencoba lagi
        }
        Cache::put("sheet.$sheet", $r['data'], self::DETIK_SIMPAN);
        return self::$cache[$sheet] = $r['data'];
    }

    public function add(string $sheet, array $data): array
    {
        $r = $this->call(['action' => 'add', 'sheet' => $sheet, 'data' => $data]);
        $this->lupakan($sheet);
        return $r;
    }

    public function update(string $sheet, $id, array $data): array
    {
        $r = $this->call(['action' => 'update', 'sheet' => $sheet, 'id' => $id, 'data' => $data]);
        $this->lupakan($sheet);
        return $r;
    }

    public function delete(string $sheet, $id): array
    {
        $r = $this->call(['action' => 'delete', 'sheet' => $sheet, 'id' => $id]);
        $this->lupakan($sheet);
        return $r;
    }

    /** Buang simpanan setelah data berubah. */
    private function lupakan(string $sheet): void
    {
        unset(self::$cache[$sheet]);
        Cache::forget("sheet.$sheet");
    }

    /** Cari satu baris berdasarkan kolom tertentu. */
    public function find(string $sheet, string $kolom, $nilai): ?array
    {
        foreach ($this->list($sheet) as $baris) {
            if (($baris[$kolom] ?? null) == $nilai) {
                return $baris;
            }
        }
        return null;
    }

    /** Peta [id => baris] untuk pencarian cepat. */
    public function byId(string $sheet): array
    {
        $peta = [];
        foreach ($this->list($sheet) as $baris) {
            $peta[$baris['id']] = $baris;
        }
        return $peta;
    }
}
