<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\PetcareController;
use App\Support\Tampilan;
use Illuminate\Http\Request;

/** Use case Admin: Melihat Laporan Reservasi. */
class ReservasiController extends PetcareController
{
    private const STATUS = ['Menunggu Pembayaran', 'Lunas', 'Selesai', 'Dibatalkan'];

    public function index(Request $request)
    {
        $filter = in_array($request->query('status'), self::STATUS, true) ? (string) $request->query('status') : '';

        $semua     = $this->sheet()->list('Reservasi');
        $reservasi = $filter === '' ? $semua : array_values(array_filter($semua, fn($r) => $r['status'] === $filter));
        usort($reservasi, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));

        return view('admin.reservasi', [
            'reservasi'   => $reservasi,
            'jumlahSemua' => count($semua),
            'filter'      => $filter,
            'statusList'  => self::STATUS,
            'usersById'   => $this->sheet()->byId('Users'),
            'layananById' => $this->sheet()->byId('Layanan'),
            'jmlCatatan'  => (new Tampilan())->hitungCatatan($this->sheet()->list('Catatan')),
        ]);
    }

    public function ubahStatus(Request $request)
    {
        $status = (string) $request->input('status');
        $filter = (string) $request->input('filter', '');

        if (in_array($status, ['Selesai', 'Dibatalkan'], true)) {
            $r = $this->sheet()->update('Reservasi', (string) $request->input('id'), ['status' => $status]);
            $pesan = $this->pesan(!empty($r['ok']) ? 'Status diperbarui.' : 'Status belum berubah.', !empty($r['ok']) ? 'success' : 'danger');
        } else {
            $pesan = $this->pesan('Status tidak dikenal.', 'danger');
        }

        return redirect()->route('admin.reservasi', $filter !== '' ? ['status' => $filter] : [])->with($pesan);
    }
}
