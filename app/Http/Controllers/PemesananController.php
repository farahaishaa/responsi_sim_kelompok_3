<?php

namespace App\Http\Controllers;

use App\Services\KuotaService;
use App\Services\PembayaranSimulasi;
use Illuminate\Http\Request;

/**
 * Alur pemilik hewan: memesan, membayar, konfirmasi, riwayat, dan membaca catatan kondisi.
 */
class PemesananController extends PetcareController
{
    private const MAKS_HARI_TITIP = 60;

    /* ---------- Memesan (use case: Memesan Layanan) ---------- */

    public function form(Request $request, string $id)
    {
        if ($this->adalahAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with($this->pesan('Admin tidak membuat pemesanan. Gunakan akun pemilik hewan.', 'info'));
        }
        $layanan = $this->sheet()->find('Layanan', 'id', $id);
        if (!$layanan) {
            return redirect()->route('layanan')->with($this->pesan('Layanan tidak ditemukan.', 'danger'));
        }

        $masuk  = (string) old('tgl_masuk', $request->query('masuk', ''));
        $keluar = (string) old('tgl_keluar', $request->query('keluar', ''));

        return view('pemesanan.pesan', [
            'layanan' => $layanan,
            'dataJs'  => [
                'penuh'    => KuotaService::malamPenuh($layanan, $this->sheet()->list('Reservasi')),
                'harga'    => (float) $layanan['harga_per_hari'],
                'masuk'    => KuotaService::tanggalValid($masuk) ? $masuk : '',
                'keluar'   => KuotaService::tanggalValid($keluar) ? $keluar : '',
                'maksHari' => self::MAKS_HARI_TITIP,
            ],
        ]);
    }

    public function simpan(Request $request, string $id)
    {
        if ($this->adalahAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        $layanan = $this->sheet()->find('Layanan', 'id', $id);
        if (!$layanan) {
            return redirect()->route('layanan')->with($this->pesan('Layanan tidak ditemukan.', 'danger'));
        }

        $namaHewan = trim((string) $request->input('nama_hewan'));
        $masuk     = (string) $request->input('tgl_masuk');
        $keluar    = (string) $request->input('tgl_keluar');
        $valid     = KuotaService::tanggalValid($masuk) && KuotaService::tanggalValid($keluar);
        $hari      = $valid ? count(KuotaService::rentangMalam($masuk, $keluar)) : 0;
        $reservasi = $this->sheet()->list('Reservasi');

        $galat = null;
        if ($namaHewan === '') {
            $galat = 'Isi nama hewan.';
        } elseif (!$valid) {
            $galat = 'Pilih tanggal masuk dan tanggal keluar.';
        } elseif ($masuk < date('Y-m-d')) {
            $galat = 'Tanggal masuk tidak boleh di masa lalu.';
        } elseif ($keluar <= $masuk) {
            $galat = 'Tanggal keluar harus setelah tanggal masuk.';
        } elseif ($hari > self::MAKS_HARI_TITIP) {
            $galat = 'Lama penitipan maksimal ' . self::MAKS_HARI_TITIP . ' hari.';
        } elseif (KuotaService::sisaKuota($layanan, $masuk, $keluar, $reservasi) < 1) {
            $galat = 'Kandang penuh pada sebagian tanggal itu. Lihat daftar tanggal penuh, lalu pilih tanggal lain.';
        }
        if ($galat) {
            return back()->withInput()->with('galat', $galat);
        }

        // Pesanan belum disimpan sebelum pelanggan menekan "Konfirmasi"
        if (!$request->has('konfirmasi')) {
            return view('pemesanan.konfirmasi', [
                'layanan'  => $layanan,
                'namaHewan' => $namaHewan,
                'masuk'    => $masuk,
                'keluar'   => $keluar,
                'hari'     => $hari,
                'total'    => $hari * (float) $layanan['harga_per_hari'],
            ]);
        }

        $r = $this->sheet()->add('Reservasi', [
            'user_id'    => $this->pengguna()['id'],
            'layanan_id' => $layanan['id'],
            'nama_hewan' => $namaHewan,
            'tgl_masuk'  => $masuk,
            'tgl_keluar' => $keluar,
            'hari'       => $hari,
            'total'      => $hari * (float) $layanan['harga_per_hari'],
            'status'     => 'Menunggu Pembayaran',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        if (empty($r['ok'])) {
            return back()->withInput()->with('galat', 'Pemesanan belum tersimpan: ' . ($r['error'] ?? 'penyebab tidak diketahui'));
        }
        return redirect()->route('bayar', ['id' => $r['data']['id']])
            ->with($this->pesan('Pemesanan dibuat. Lanjutkan dengan pembayaran.'));
    }

    /* ---------- Membayar (use case: Melakukan Pembayaran) ---------- */

    public function bayar(string $id)
    {
        $res = $this->reservasiMilikSendiri($id);
        if (!$res) {
            return redirect()->route('riwayat')->with($this->pesan('Pemesanan tidak ditemukan.', 'danger'));
        }
        if ($res['status'] !== 'Menunggu Pembayaran') {
            return redirect()->route('riwayat')->with($this->pesan('Pemesanan ini tidak sedang menunggu pembayaran.', 'info'));
        }
        return view('pemesanan.bayar', [
            'res'     => $res,
            'layanan' => $this->sheet()->find('Layanan', 'id', $res['layanan_id']),
        ]);
    }

    public function prosesBayar(Request $request, string $id)
    {
        $res = $this->reservasiMilikSendiri($id);
        if (!$res || $res['status'] !== 'Menunggu Pembayaran') {
            return redirect()->route('riwayat')->with($this->pesan('Pemesanan ini tidak bisa dibayar.', 'danger'));
        }

        if ($request->has('batal')) {
            $this->sheet()->update('Reservasi', $res['id'], ['status' => 'Dibatalkan']);
            return redirect()->route('riwayat')->with($this->pesan('Pemesanan dibatalkan.', 'warning'));
        }

        $metode = (string) $request->input('metode');
        $hasil  = PembayaranSimulasi::proses($metode, (float) $res['total']);
        if (!$hasil['sukses']) {
            return back()->with('galat', $hasil['pesan'] . ' Pilih metode pembayaran lalu coba lagi.');
        }

        $this->sheet()->add('Pembayaran', [
            'reservasi_id' => $res['id'],
            'metode'       => $metode,
            'jumlah'       => $res['total'],
            'status'       => 'Berhasil',
            'kode_ref'     => $hasil['kode_ref'],
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
        $this->sheet()->update('Reservasi', $res['id'], ['status' => 'Lunas']);
        return redirect()->route('sukses', ['id' => $res['id']]);
    }

    /** Langkah terakhir: konfirmasi setelah pembayaran berhasil. */
    public function sukses(string $id)
    {
        $res = $this->reservasiMilikSendiri($id);
        if (!$res || !in_array($res['status'], ['Lunas', 'Selesai'], true)) {
            return redirect()->route('riwayat')->with($this->pesan('Pemesanan tidak ditemukan atau belum dibayar.', 'danger'));
        }
        return view('pemesanan.sukses', [
            'res'     => $res,
            'layanan' => $this->sheet()->find('Layanan', 'id', $res['layanan_id']),
            'bayar'   => $this->sheet()->find('Pembayaran', 'reservasi_id', $res['id']),
        ]);
    }

    /* ---------- Riwayat & catatan (use case: Melihat Riwayat Pemesanan) ---------- */

    public function riwayat()
    {
        if ($this->adalahAdmin()) {
            return redirect()->route('admin.reservasi');
        }
        $uid  = $this->pengguna()['id'];
        $data = array_values(array_filter($this->sheet()->list('Reservasi'), fn($r) => $r['user_id'] == $uid));
        usort($data, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));

        return view('pemesanan.riwayat', [
            'data'        => $data,
            'layananById' => $this->sheet()->byId('Layanan'),
            'jmlCatatan'  => (new \App\Support\Tampilan())->hitungCatatan($this->sheet()->list('Catatan')),
        ]);
    }

    /** Pemilik membaca catatan kondisi harian dari pengelola. */
    public function catatan(string $id)
    {
        $res = $this->reservasiMilikSendiri($id);
        if (!$res || !in_array($res['status'], ['Lunas', 'Selesai'], true)) {
            return redirect()->route('riwayat')
                ->with($this->pesan('Catatan hanya tersedia untuk pemesananmu yang sudah dibayar.', 'danger'));
        }
        $catatan = array_values(array_filter($this->sheet()->list('Catatan'), fn($c) => $c['reservasi_id'] == $res['id']));
        usort($catatan, fn($a, $b) => strcmp($b['created_at'], $a['created_at'])); // terbaru di atas

        return view('pemesanan.catatan', [
            'res'     => $res,
            'layanan' => $this->sheet()->find('Layanan', 'id', $res['layanan_id']),
            'catatan' => $catatan,
        ]);
    }

    /** Reservasi dengan id tertentu, hanya bila milik pengguna yang login. */
    private function reservasiMilikSendiri(string $id): ?array
    {
        $res = $this->sheet()->find('Reservasi', 'id', $id);
        return ($res && $res['user_id'] == $this->pengguna()['id']) ? $res : null;
    }
}
