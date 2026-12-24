<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\PetcareController;
use App\Services\KuotaService;
use App\Support\Tampilan;
use Illuminate\Http\Request;

/** Admin menulis catatan kondisi harian untuk hewan yang sedang dititip. */
class CatatanController extends PetcareController
{
    /** Daftar hewan yang bisa diberi catatan (status Lunas), yang sedang menginap di atas. */
    public function index()
    {
        $semuaCatatan = $this->sheet()->list('Catatan');

        $aktif = array_values(array_filter($this->sheet()->list('Reservasi'), fn($r) => $r['status'] === 'Lunas'));
        usort($aktif, fn($a, $b) =>
            [!KuotaService::sedangMenginap($a), $a['tgl_masuk']] <=> [!KuotaService::sedangMenginap($b), $b['tgl_masuk']]);

        $terakhir = []; // kondisi terakhir tiap hewan
        foreach ($semuaCatatan as $c) {
            if (!isset($terakhir[$c['reservasi_id']]) || $c['created_at'] > $terakhir[$c['reservasi_id']]['created_at']) {
                $terakhir[$c['reservasi_id']] = $c;
            }
        }

        return view('admin.catatan-daftar', [
            'aktif'       => $aktif,
            'terakhir'    => $terakhir,
            'jmlCatatan'  => (new Tampilan())->hitungCatatan($semuaCatatan),
            'usersById'   => $this->sheet()->byId('Users'),
            'layananById' => $this->sheet()->byId('Layanan'),
        ]);
    }

    public function detail(string $id)
    {
        $res = $this->sheet()->find('Reservasi', 'id', $id);
        if (!$res) {
            return redirect()->route('admin.catatan');
        }
        $catatan = array_values(array_filter($this->sheet()->list('Catatan'), fn($c) => $c['reservasi_id'] == $res['id']));
        usort($catatan, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));

        return view('admin.catatan-detail', [
            'res'         => $res,
            'catatan'     => $catatan,
            'bisaMenulis' => $res['status'] === 'Lunas',
            'usersById'   => $this->sheet()->byId('Users'),
            'layananById' => $this->sheet()->byId('Layanan'),
        ]);
    }

    public function simpan(Request $request, string $id)
    {
        $res = $this->sheet()->find('Reservasi', 'id', $id);
        if (!$res || $res['status'] !== 'Lunas') {
            return redirect()->route('admin.catatan')
                ->with($this->pesan('Catatan hanya bisa ditulis untuk pemesanan berstatus Lunas.', 'danger'));
        }

        $kondisi = (string) $request->input('kondisi');
        $isi     = trim((string) $request->input('catatan'));
        if (!isset((new Tampilan())->daftarKondisi()[$kondisi]) || $isi === '' || mb_strlen($isi) > 500) {
            return redirect()->route('admin.catatan.detail', ['id' => $res['id']])
                ->with($this->pesan('Pilih kondisi dan tulis catatan (maksimal 500 karakter).', 'danger'));
        }

        $r = $this->sheet()->add('Catatan', [
            'reservasi_id' => $res['id'],
            'kondisi'      => $kondisi,
            'catatan'      => $isi,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
        return redirect()->route('admin.catatan.detail', ['id' => $res['id']])->with($this->pesan(
            !empty($r['ok']) ? 'Catatan disimpan dan langsung terlihat oleh pemilik.' : 'Catatan belum tersimpan.',
            !empty($r['ok']) ? 'success' : 'danger'
        ));
    }
}
