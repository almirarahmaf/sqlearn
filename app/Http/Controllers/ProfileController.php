<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Avatar;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Menampilkan halaman pelengkapan profil
    public function complete()
    {
        $user = Auth::user();

        // Jika profil sudah lengkap, arahkan ke dashboard
        if ($user->profile?->profile_completed_at) {
            if ($user->role === 'siswa') {
                return redirect()->route('dashboard.siswa');
            }

            return redirect()->route('dashboard.guru');
        }

        $avatars = Avatar::where('is_active', true)->get();

        return view('profile-complete', compact('avatars'));
    }


    public function store(Request $request)
    {
        $user = Auth::user();

        // Jika profil sudah lengkap, langsung arahkan ke dashboard
        if ($user->profile?->profile_completed_at) {
            if ($user->role === 'siswa') {
                return redirect()->route('dashboard.siswa');
            }

            return redirect()->route('dashboard.guru');
        }

        // Validasi data profil
        $request->validate([
            'avatar_id' => 'required|exists:avatars,id',
            'school_name' => 'required|string|max:255',
        ], [
            'avatar_id.required' => 'Silakan pilih avatar terlebih dahulu.',
            'avatar_id.exists' => 'Pilihan avatar tidak valid.',
            'school_name.required' => 'Nama sekolah wajib diisi.',
        ]);

        // Simpan profil pengguna
        Profile::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'avatar_id' => $request->avatar_id,
                'school_name' => $request->school_name,
                'profile_completed_at' => now(),
            ]
        );

        // Arahkan ke dashboard sesuai role
        if (Auth::user()->role === 'siswa') {
            return redirect(route('dashboard.siswa'));
        }

        return redirect(route('dashboard.guru'));
    }

}
