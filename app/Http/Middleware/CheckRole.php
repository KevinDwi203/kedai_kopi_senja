<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class CheckRole
{
    //memeriksa role pengguna
    public function handle(Request $request, Closure $next, ...$role): Response
    {
        //Cek apakah pengguna sudah login
        if (!Auth::check()){
            return redirect()->route('login');
        }

        $user = Auth::user();

        //Cek apakah role pengguna sesuai
        if (in_array($user->role, $role)) {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}