<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan formulir login
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('beranda');
        }

        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    // Proses login (Mendukung Pembeli & Admin, Email & Username)
    public function login(Request $request)
    {
        $login = $request->input('login')
            ?? $request->input('email')
            ?? $request->input('username_pembeli')
            ?? $request->input('username_admin')
            ?? $request->input('username');

        $password = $request->input('password')
            ?? $request->input('password_pembeli')
            ?? $request->input('password_admin');

        $roleChoice = $request->input('role', 'pembeli');
        $remember = $request->boolean('remember');

        if (empty($login)) {
            return back()->withErrors([
                'email' => 'Silakan masukkan Username atau Email Anda.',
            ])->withInput();
        }

        if (empty($password)) {
            return back()->withErrors([
                'email' => 'Silakan masukkan Kata Sandi Anda.',
            ])->withInput();
        }

        // Cari pengguna berdasarkan email atau username (case-insensitive)
        $user = User::where(function ($query) use ($login) {
            $query->where('email', $login)
                  ->orWhere('name', $login)
                  ->orWhereRaw('LOWER(email) = ?', [strtolower($login)])
                  ->orWhereRaw('LOWER(name) = ?', [strtolower($login)]);
        })->first();

        // Kemudahan jika pengguna mengetik 'admin' untuk akun admin
        if (!$user && strtolower(trim($login)) === 'admin') {
            $user = User::where('role', 'admin')->first();
        }

        if (!$user || !Hash::check($password, $user->password)) {
            return back()->withErrors([
                'email' => 'Username/Email atau kata sandi yang Anda masukkan tidak sesuai.',
            ])->withInput();
        }

        // Validasi ketat kesesuaian peran antara tab login dengan role akun di database
        if ($roleChoice === 'admin' && $user->role !== 'admin') {
            return back()->withErrors([
                'email' => 'Akun Anda tidak memiliki hak akses Administrator. Silakan masuk melalui tab User (Pembeli).',
            ])->withInput();
        }

        if ($roleChoice !== 'admin' && $user->role === 'admin') {
            return back()->withErrors([
                'email' => 'Akun Administrator wajib masuk melalui tab Admin.',
            ])->withInput();
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Administrator SYE_LAD!');
        }

        return redirect()->route('beranda')->with('success', 'Selamat datang di Toko Salad Buah SYE_LAD!');
    }

    // Tampilkan formulir registrasi pembeli
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('beranda');
        }
        return view('auth.register');
    }

    // Proses registrasi pembeli baru
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'no_hp'    => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'email.unique'       => 'Alamat email ini sudah terdaftar. Silakan masuk atau gunakan email lain.',
            'no_hp.required'     => 'Nomor WhatsApp / HP aktif wajib diisi.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'no_telp'  => $request->no_hp,
            'alamat'   => $request->alamat ?? 'Pontianak, Kalimantan Barat',
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan',
        ]);

        Auth::login($user);

        return redirect()->route('beranda')->with('success', 'Registrasi berhasil! Selamat datang di aplikasi pemesanan SYE_LAD.');
    }

    // Tampilkan formulir registrasi admin
    public function showAdminRegisterForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('beranda');
        }
        return view('auth.admin-register');
    }

    // Proses registrasi admin baru
    public function registerAdmin(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'no_hp'    => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required'      => 'Nama administrator wajib diisi.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'email.unique'       => 'Alamat email ini sudah terdaftar.',
            'no_hp.required'     => 'Nomor WhatsApp / HP aktif wajib diisi.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'no_telp'  => $request->no_hp,
            'alamat'   => $request->alamat ?? 'Pontianak, Kalimantan Barat',
            'password' => Hash::make($request->password),
            'role'     => 'admin',
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('success', 'Akun Administrator baru berhasil didaftarkan! Selamat datang di Panel Admin SYE_LAD.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
