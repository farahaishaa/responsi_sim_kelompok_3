<?php

namespace App\Http\Controllers;

use App\Services\SheetClient;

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

    protected function pesan(string $isi, string $tipe = 'success'): array
    {
        return ['pesan' => $isi, 'tipe' => $tipe];
    }
}
