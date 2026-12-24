<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SheetClient
{

    private static array $cache = [];

    private static ?string $galat = null;

    private const DETIK_SIMPAN = 60;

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
        $percobaan = ($payload['action'] ?? '') === 'list' ? 2 : 1; 

        $respon = null;
        $pesanGalat = '';
        for ($i = 0; $i < $percobaan && $respon === null; $i++) {
            try {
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

    public function list(string $sheet): array
    {
        if (isset(self::$cache[$sheet])) {
            return self::$cache[$sheet];
        }
    
        $tersimpan = Cache::get("sheet.$sheet");
        if ($tersimpan !== null) {
            return self::$cache[$sheet] = $tersimpan;
        }
        $r = $this->call(['action' => 'list', 'sheet' => $sheet]);
        if (empty($r['ok'])) {
            return []; 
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

    private function lupakan(string $sheet): void
    {
        unset(self::$cache[$sheet]);
        Cache::forget("sheet.$sheet");
    }

    public function find(string $sheet, string $kolom, $nilai): ?array
    {
        foreach ($this->list($sheet) as $baris) {
            if (($baris[$kolom] ?? null) == $nilai) {
                return $baris;
            }
        }
        return null;
    }


    public function byId(string $sheet): array
    {
        $peta = [];
        foreach ($this->list($sheet) as $baris) {
            $peta[$baris['id']] = $baris;
        }
        return $peta;
    }
}
