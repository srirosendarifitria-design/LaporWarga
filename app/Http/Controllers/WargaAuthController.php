<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WargaAuthController extends Controller
{
    // Halaman Register
    public function showRegister()
    {
        return view('warga.register');
    }

    // Proses Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'nomor_hp' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'password' => Hash::make($request->password),
            'role' => 'warga',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')
            ->with('success', 'Pendaftaran berhasil!');
    }

    // Halaman Login Warga
    public function showLogin()
    {
        return view('warga.login');
    }

    // Proses Login Warga
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->login)
            ->orWhere('email', $request->login)
            ->first();

        if (
            !$user ||
            $user->role !== 'warga' ||
            !Hash::check($request->password, $user->password)
        ) {
            return back()
                ->withErrors(['login' => 'Username/email atau password salah.'])
                ->onlyInput('login');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')
            ->with('success', 'Login berhasil. Selamat datang!');
    }

    // Logout Warga
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/warga/login')
            ->with('success', 'Berhasil logout.');
    }
}