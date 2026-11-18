<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    //menampilkan form login
    public function showLoginForm(): View
    {
        return view('login');
    }
    
    //memproses login
    public function login(Request $request): RedirectResponse
    {
        //validasi form harus di isi
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ],[
            'username.required' => 'usernamae wajib diisi',
            'password.required' => 'password wajib diisi',
        ]);

        //mencocokan username dan password yng di isi
        if(Auth::attempt($credentials))
        {
            //membuat ulang id mencegah serangan session
            $request->session()->regenerate();

            //mengarahkan pengguna sesuai role
            $user = Auth::user();

            if($user->isManajer())
            {
                return redirect()->intended(route('manajer.dashboard'));
            }
            if($user->isKasir())
            {
                return redirect()->intended(route('kasir.dashboard'));
            }
        }

        //mengembalikan ke form login dengan pesan error
        return back()->withErrors([
            'username' => 'Username atau password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }
    //memproses logout 
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        //menghapus data sesi
        $request->session()->invalidate();
        //membuat ulang token CSRF baru untuk keamanan form berikutnya
        $request->session()->regenerateToken();

        return redirect()->route('login');

    }
}