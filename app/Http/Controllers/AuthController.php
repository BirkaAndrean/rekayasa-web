<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * ----------------------------------------------------
     *  Tampilkan Halaman Register
     * ----------------------------------------------------
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * ----------------------------------------------------
     *  Proses Register
     * ----------------------------------------------------
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        // Buat user baru
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Login otomatis setelah register
        Auth::login($user);

        return redirect()->intended('/dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang.');
    }

    /**
     * ----------------------------------------------------
     *  Tampilkan Halaman Login
     * ----------------------------------------------------
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * ----------------------------------------------------
     *  Proses Login
     * ----------------------------------------------------
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * ----------------------------------------------------
     *  Logout
     * ----------------------------------------------------
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Anda telah logout.');
    }
}
