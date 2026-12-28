<?php

namespace App\Console\Commands;

use App\Services\SheetClient;
use Illuminate\Console\Command;

/**
 * php artisan petcare:admin admin@petcare.com "123admin" "admin"
 * email: "admin@petcare.com" password:"123admin"
 *
 * Pendaftaran lewat situs selalu menghasilkan akun pemilik hewan, jadi akun admin
 * hanya bisa dibuat dengan perintah ini.
 */
class PetcareBuatAdmin extends Command
{
    protected $signature = 'petcare:admin {email} {password} {nama=Admin}';
    protected $description = 'Buat akun admin PetCare di sheet Users';

    public function handle(SheetClient $sheet): int
    {
        date_default_timezone_set(config('petcare.timezone', 'Asia/Jakarta'));

        $email = strtolower(trim($this->argument('email')));
        $pass  = (string) $this->argument('password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
            $this->error('Email harus valid dan password minimal 6 karakter.');
            return self::FAILURE;
        }
        if ($sheet->find('Users', 'email', $email)) {
            $this->error("Email $email sudah terdaftar di sheet Users.");
            return self::FAILURE;
        }

        $r = $sheet->add('Users', [
            'nama'          => $this->argument('nama'),
            'email'         => $email,
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
            'role'          => 'admin',
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
        if (empty($r['ok'])) {
            $this->error('Gagal: ' . ($r['error'] ?? 'penyebab tidak diketahui'));
            return self::FAILURE;
        }
        $this->info("Akun admin dibuat: $email");
        return self::SUCCESS;
    }
}
