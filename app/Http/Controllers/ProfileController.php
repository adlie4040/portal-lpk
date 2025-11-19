<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Pastikan hanya user terautentikasi yang bisa mengakses controller ini
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show edit profile form.
     */
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    /**
     * Update profile (name, email).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Delete user account.
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        // optional: kamu bisa minta konfirmasi password sebelum delete,
        // untuk contoh ini kita hapus langsung setelah logout
        Auth::logout();

        // hapus user
        $user->delete();

        // invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Akun berhasil dihapus.');
    }
}
