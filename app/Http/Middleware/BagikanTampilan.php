<?php

namespace App\Http\Middleware;

use App\Support\Tampilan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

/**
 * Berjalan di semua halaman PetCare:
 * - mengatur zona waktu (supaya date() memakai WIB di semua versi Laravel)
 * - membagikan $t (pembantu tampilan) dan $pengguna (pengguna yang login) ke semua view
 */
class BagikanTampilan
{
    public function handle(Request $request, Closure $next)
    {
        date_default_timezone_set(config('petcare.timezone', 'Asia/Jakarta'));

        View::share('t', new Tampilan());
        View::share('pengguna', $request->session()->get('user'));

        return $next($request);
    }
}
