<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // Jika user admin tapi belum di-approve
            if (Auth::user()->is_admin == 0) {
                Auth::logout();
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun admin Anda belum diverifikasi oleh admin utama.'
                ]);
            }
            // Jika admin aktif
            if (Auth::user()->is_admin == 1) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang di Dashboard Admin!');
            }
            // Jika user biasa
            return redirect()->route('user.app')
                ->with('error', 'Anda tidak memiliki akses ke halaman admin.');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'is_admin' => 0
            ]);
        } catch (\Exception $e) {
            // Log error jika ada masalah saat registrasi
            \Log::error('Gagal registrasi user: '.$e->getMessage());
            return back()->withErrors(['email' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.'])->withInput();
        }

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login. Akun Anda akan diverifikasi oleh admin sebelum dapat mengakses dashboard.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
} 