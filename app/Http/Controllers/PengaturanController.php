<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('pengaturan.index');
    }

    // Memproses penggantian password akun staf 
    public function updatePassword(Request $request)
    {
        // Validasi password lama sesuai dan password baru minimal 8 karakter dengan konfirmasi
        $validated = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password_lama.required' => 'Password saat ini wajib diisi.',
            'password_lama.current_password' => 'Password saat ini tidak sesuai.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $user = Auth::user();

        // Mengupdate password user
        $user->password = $validated['password_baru'];
        $user->save();

        return redirect()->route('pengaturan.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}