<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Login, daftar, dan keluar. Akun disimpan di sheet Users.
 * Password memakai password_hash()/password_verify() bawaan PHP (bcrypt), jadi hash-nya
 * kompatibel dengan versi PHP native dan tidak bergantung pada pengaturan hashing Laravel.
 */
class AuthController extends PetcareController
{
    public function formLogin()
    {
        if ($this->pengguna()) {
            return redirect()->to($this->beranda());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $email = strtolower(trim((string) $request->input('email')));
        $pass  = (string) $request->input('password');

        $user = $this->sheet()->find('Users', 'email', $email);
        if (!$user || !password_verify($pass, $user['password_hash'])) {
            return back()->withInput($request->only('email'))
                ->with('galat', 'Email atau password salah.');
        }

        $request->session()->regenerate();
        $request->session()->put('user', [
            'id'    => $user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ]);

        $tujuan = $this->tujuanSetelahLogin($request, $user['role']);
        return redirect()->to($tujuan)->with($this->pesan('Selamat datang, ' . $user['nama'] . '.'));
    }

    public function formDaftar()
    {
        return view('auth.register');
    }

    public function daftar(Request $request)
    {
        $nama  = trim((string) $request->input('nama'));
        $email = strtolower(trim((string) $request->input('email')));
        $pass  = (string) $request->input('password');
        $pass2 = (string) $request->input('password2');

        $galat = null;
        if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $galat = 'Isi nama dan email yang valid.';
        } elseif (strlen($pass) < 6) {
            $galat = 'Password minimal 6 karakter.';
        } elseif ($pass !== $pass2) {
            $galat = 'Konfirmasi password tidak sama.';
        } elseif ($this->sheet()->find('Users', 'email', $email)) {
            $galat = 'Email ini sudah terdaftar. Coba masuk, atau pakai email lain.';
        }
        if ($galat) {
            return back()->withInput($request->only('nama', 'email'))->with('galat', $galat);
        }

        $r = $this->sheet()->add('Users', [
            'nama'          => $nama,
            'email'         => $email,
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
            'role'          => 'pemilik', // pendaftaran publik selalu menjadi pemilik hewan
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
        if (empty($r['ok'])) {
            return back()->withInput($request->only('nama', 'email'))
                ->with('galat', 'Akun belum tersimpan: ' . ($r['error'] ?? 'penyebab tidak diketahui'));
        }
        return redirect()->route('login')->with($this->pesan('Akun dibuat. Silakan masuk.'));
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function beranda(): string
    {
        return $this->adalahAdmin() ? route('admin.dashboard') : route('layanan');
    }

    /** Halaman yang tadi diminta (bila aman), atau halaman utama sesuai peran. */
    private function tujuanSetelahLogin(Request $request, string $role): string
    {
        $next = (string) $request->session()->pull('next', '');
        if ($role === 'admin') {
            return route('admin.dashboard');
        }
        // hanya path di situs ini ("/..."), bukan "//host" atau "/\host"
        return preg_match('#^/(?![/\\\\])#', $next) ? $next : route('layanan');
    }
}
