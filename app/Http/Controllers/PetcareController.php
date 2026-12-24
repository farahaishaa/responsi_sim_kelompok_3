<?php

namespace App\Http\Controllers;

use App\Services\SheetClient;

/**
 * Dasar semua controller PetCare: akses cepat ke spreadsheet dan pengguna yang login.
 */
abstract class PetcareController extends Controller
{
    protected function sheet(): SheetClient
    {
        return app(SheetClient::class);
    }

    protected function pengguna(): ?array
    {
        return session('user');
    }

    protected function adalahAdmin(): bool
    {
        return ($this->pengguna()['role'] ?? '') === 'admin';
    }

    /** Data flash message untuk ->with(...): pesan('Tersimpan.') atau pesan('Gagal.', 'danger'). */
    protected function pesan(string $isi, string $tipe = 'success'): array
    {
        return ['pesan' => $isi, 'tipe' => $tipe];
    }
}
