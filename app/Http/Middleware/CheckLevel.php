<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckLevel
{
    public function handle(Request $request, Closure $next, $level)
    {
        $user = Auth::guard('petugas')->user();

        if ($user && $user->level === $level) {
            return $next($request);
        }

        return redirect('/unauthorized'); // Halaman jika level tidak sesuai
    }
}
