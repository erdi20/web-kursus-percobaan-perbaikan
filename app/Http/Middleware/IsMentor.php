<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Closure;

class IsMentor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login dan apakah rolenya 'mentor'
        if (Auth::check() && Auth::user()->role === 'mentor') {
            return $next($request);
        }

        // Jika bukan mentor, lempar ke halaman depan atau kasih error 403
        return redirect('/')->with('error', 'Eits, lo nggak punya akses ke halaman Mentor!');
    }
}
