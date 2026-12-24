<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;


class PetcareAuth
{
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        $user = $request->session()->get('user');

        if (!$user) {
            if ($request->isMethod('GET')) {
                $request->session()->put('next', $request->getRequestUri());
            }
            return redirect()->route('login')
                ->with(['pesan' => 'Masuk dulu untuk melanjutkan.', 'tipe' => 'info']);
        }

        if ($role === 'admin' && ($user['role'] ?? '') !== 'admin') {
            abort(403, 'Akses ditolak: halaman ini khusus admin.');
        }

        return $next($request);
    }
}
