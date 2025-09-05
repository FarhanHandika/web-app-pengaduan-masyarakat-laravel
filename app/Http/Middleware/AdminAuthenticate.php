<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah pengguna yang terautentikasi adalah petugas dan memiliki level admin
        if (!Auth::guard('petugas')->check() || Auth::guard('petugas')->user()->level !== 'admin') {
            return redirect('/login')->with('error', 'Anda harus login sebagai admin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
