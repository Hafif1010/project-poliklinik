<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // <-- Tambahkan ini

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil / ganti password.
     */
    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * Update password pengguna yang sedang login.
     */
    public function updatePassword(ChangePasswordRequest $request)
    {
        $user = Auth::user();

        $user->update([
            'password' => Hash::make($request->password), // <-- Gunakan Hash::make() di sini
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }
}