<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    // Menampilkan halaman lupa password
    public function create()
    {
        return view('forgot-password');
    }

    // Mengirim link reset password ke email
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'Link reset password berhasil dikirim ke email kamu.')
            : back()->withErrors([
                'email' => 'Link reset password gagal dikirim. Periksa kembali email kamu.',
            ]);
    }
}