<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;               // <-- Tambahkan ini
use Illuminate\Support\Facades\Hash; // <-- Tambahkan ini

class AuthManualController extends Controller
{
    //
    public function index()
    {
        return view('manual-auth.login');
    }

    public function LoginProses(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('kategori.index');
        }
        // Authentication failed
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function Logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ========== TAMBAHKAN DUA METHOD DI BAWAH INI ==========
    // Menampilkan form registrasi
    public function register()
    {
        return view('manual-auth.register');
    }

    // Memproses registrasi
    public function RegisterProses(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Login otomatis setelah register
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('kategori.index');
    }
}