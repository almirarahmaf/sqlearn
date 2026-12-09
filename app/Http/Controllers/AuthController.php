<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman register
    function register() {
        return view('register');
    }    

    // Proses register
    function registerProcess(Request $request) {

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:guru,siswa'
        ], 
        [
            'name.required' => 'Nama lengkap wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'role.required' => 'Silakan pilih jenis akun',
            'role.in' => 'Jenis akun tidak valid'
        ]);

        // Simpan data pengguna
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->save();

        // Redirect ke halaman login
        return redirect('/login')->with(
            'success',
            'Registrasi berhasil! Silakan login menggunakan akun Anda.'
        );
    }


    // Menampilkan halaman login
    function login() {
        return view('login');
    }

    // Proses login
    function loginValidation(request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ],[
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi'
        ]);

        $infologin = [
            'email' => $request->email,
            'password' => $request->password
        ];

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect('/login')
                ->withErrors([
                    'login' => 'Email belum terdaftar. Silakan daftar terlebih dahulu.',
                ])
                ->withInput($request->only('email'));
        }

        // remember me
        if (Auth::attempt($infologin)) {
            $request->session()->regenerate();

            if ($request->boolean('remember')) {
                Cookie::queue('remember_email', $request->email, 60 * 24 * 30);
            } else {
                Cookie::queue(Cookie::forget('remember_email'));
            }

            $user = Auth::user();

            // Periksa kelengkapan profil
            if (!$user->profile || !$user->profile->profile_completed_at) {
                return redirect()->route('profile.complete');
            }

            // Arahkan berdasarkan role
            if ($user->role === 'siswa') {
                return redirect(route('dashboard.siswa'));
            }

            return redirect(route('dashboard.guru'));
        }

        return redirect('/login')
            ->withErrors([
                'login' => 'Email atau password yang dimasukkan salah.',
            ])
            ->withInput($request->only('email'));
        
        // Tanpa remember me
        // if(Auth::attempt($infologin)) {
        //     $request->session()->regenerate();
        //     if (Auth::user()->role === 'siswa') {
        //         return redirect('/dashboard-siswa');
        //     }else {
        //         return redirect('/dashboard-guru');
        //     }
        // } else {
        //     return redirect('/login')->withErrors('Email atau Password yang dimasukan salah')->withInput();
        // }
    }

    function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect(route('login'));
    }
}
