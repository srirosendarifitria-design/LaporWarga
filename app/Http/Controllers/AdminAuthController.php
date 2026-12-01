<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_login')) {
            return redirect('/admin');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = User::where('username', $credentials['username'])->first();

        if ($admin && Hash::check($credentials['password'], $admin->password)) {
            $request->session()->regenerate();

            session([
                'admin_login' => true,
                'admin_id' => $admin->id,
            ]);

            return redirect('/admin');
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah!');
    }

    // Menampilkan profil admin
    public function showProfile()
    {
        $admin = User::findOrFail(session('admin_id'));

        return view('admin.profile', compact('admin'));
    }

    // Memperbarui profil admin
    public function updateProfile(Request $request)
    {
        $admin = User::findOrFail(session('admin_id'));

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $admin->id,
        ]);

        $admin->name = $request->name;
        $admin->username = $request->username;
        $admin->save();

        return back()->with('success', 'Profil admin berhasil diperbarui!');
    }

    // Mengganti password admin
    public function updatePassword(Request $request)
    {
        $admin = User::findOrFail(session('admin_id'));

        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:8|confirmed',
        ], [
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if (!Hash::check($request->password_lama, $admin->password)) {
            return back()->with('password_error', 'Password lama salah!');
        }

        $admin->password = $request->password_baru;
        $admin->save();

        return back()->with('password_success', 'Password berhasil diperbarui!');
    }

    // Logout admin
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}