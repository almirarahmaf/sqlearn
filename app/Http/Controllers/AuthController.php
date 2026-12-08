<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\User;

class AuthController extends Controller
{
    function login() {
        return view('login');
    }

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

            if (Auth::user()->role === 'siswa') {
                return redirect('/dashboard-siswa');
            }

            return redirect('/dashboard-guru');
        }

        return redirect('/login')
            ->withErrors([
                'login' => 'Email atau password yang dimasukkan salah.',
            ])
            ->withInput($request->only('email'));
        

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
        return redirect('/login');
    }
}
