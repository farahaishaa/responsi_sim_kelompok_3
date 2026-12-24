<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\PetcareController;
use Illuminate\Http\Request;

/** Use case Admin: Menambahkan, Mengubah, dan Menghapus Data Layanan. */
class LayananController extends PetcareController
{
    public function index()
    {
        return view('admin.layanan', ['layanan' => $this->sheet()->list('Layanan')]);
    }

    public function simpan(Request $request)
    {
        $aksi = (string) $request->input('aksi');

        if ($aksi === 'hapus') {
            $id = (string) $request->input('id');
            $aktif = array_filter($this->sheet()->list('Reservasi'), fn($r) =>
                $r['layanan_id'] == $id && in_array($r['status'], ['Menunggu Pembayaran', 'Lunas'], true));
            if ($aktif) {
                return $this->kembali('Layanan belum bisa dihapus karena masih punya ' . count($aktif) . ' pemesanan aktif.', 'danger');
            }
            $r = $this->sheet()->delete('Layanan', $id);
            return $this->kembali(!empty($r['ok']) ? 'Layanan dihapus.' : 'Layanan belum terhapus.', !empty($r['ok']) ? 'success' : 'danger');
        }

        $foto = trim((string) $request->input('foto_url'));
        $data = [
            'nama'           => trim((string) $request->input('nama')),
            'jenis_hewan'    => (string) $request->input('jenis_hewan', 'Lainnya'),
            'deskripsi'      => trim((string) $request->input('deskripsi')),
            'harga_per_hari' => max(0, (int) $request->input('harga_per_hari')),
            'kuota'          => max(1, (int) $request->input('kuota', 1)),
            'foto_url'       => $foto,
        ];

        if ($data['nama'] === '' || $data['harga_per_hari'] <= 0) {
            return $this->kembali('Isi nama layanan dan harga per hari.', 'danger');
        }
        if ($foto !== '' && !preg_match('#^https?://\S+$#i', $foto)) {
            return $this->kembali('URL foto harus diawali http:// atau https://', 'danger');
        }

        if ($aksi === 'tambah') {
            $r = $this->sheet()->add('Layanan', $data);
            return $this->kembali(!empty($r['ok']) ? 'Layanan ditambahkan.' : 'Layanan belum tersimpan.', !empty($r['ok']) ? 'success' : 'danger');
        }
        if ($aksi === 'ubah') {
            $r = $this->sheet()->update('Layanan', (string) $request->input('id'), $data);
            return $this->kembali(!empty($r['ok']) ? 'Layanan diperbarui.' : 'Perubahan belum tersimpan.', !empty($r['ok']) ? 'success' : 'danger');
        }
        return $this->kembali('Aksi tidak dikenal.', 'danger');
    }

    private function kembali(string $isi, string $tipe)
    {
        return redirect()->route('admin.layanan')->with($this->pesan($isi, $tipe));
    }
}
