<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\Avatar;
use App\Models\Profile;
use App\Models\User;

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

        $avatars = Avatar::where('is_active', true)
            ->orderBy('id', 'asc')
            ->get();

        return view('profile-complete', compact('avatars'));
    }

    // Proses complete profile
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

    // Menampilakn halaman edit profile
    public function edit() 
    {
        $user = Auth::user();
        $profile = $user->profile;
        $profile?->load('avatar');
        $avatars = Avatar::where('is_active', true)->get();
        
        return view('edit-profile', compact(
            'user',
            'profile',
            'avatars'
        ));
    }

    // Memperbarui profil pengguna
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $profile = $user->profile;

        // Aturan validasi dasar
        $rules = [
            'name' => 'required|string|max:255',
            'avatar_id' => 'required|exists:avatars,id',
            'school_name' => 'required|string|max:255',
        ];

        // Validasi email khusus guru
        if ($user->role === 'guru') {
            $rules['email'] = 'required|email|unique:users,email,' . $user->id;
        }

        // Validasi data
        $validated = $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'avatar_id.required' => 'Silakan pilih avatar.',
            'avatar_id.exists' => 'Avatar yang dipilih tidak valid.',
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
        ]);

        // Update nama pengguna
        $user->name = $validated['name'];

        // Update email hanya untuk guru
        if ($user->role === 'guru') {
            $user->email = $validated['email'];
        }

        $user->save();

        // Update profil
        $profile->update([
            'avatar_id' => $validated['avatar_id'],
            'school_name' => $validated['school_name'],
        ]);

        return redirect()
            ->route('edit.profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    // Proses update password
    public function updatePassword(Request $request)
    {
        // Validasi password
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        // Update password pengguna
        /** @var User $user */
        $user = Auth::user();
        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('edit.profile')
            ->with('password_success', 'Password berhasil diperbarui!');
    }

}
