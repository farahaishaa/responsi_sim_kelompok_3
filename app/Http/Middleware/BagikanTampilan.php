<?php

namespace App\Http\Middleware;

use App\Support\Tampilan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;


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
