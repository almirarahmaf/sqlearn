<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class StudentController extends Controller
{
    
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = User::where('role', 'siswa')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) { 
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('profile', function ($profileQuery) use ($search) {
                        $profileQuery->where('school_name', 'like', "%{$search}%");
                    });
                });
            })
            // ->oldest()
            ->paginate(20)
            ->withQueryString();

        return view('guru-data-siswa', compact('students', 'search'));
    }

    public function show(string $id)
    {
        $student = User::where('role', 'siswa')
            ->with('profile.avatar')
            ->findOrFail($id);

        return view('guru-detail-data-siswa', compact('student'));
    }

    public function edit(string $id)
    {
        $student = User::where('role', 'siswa')
            ->with('profile')
            ->findOrFail($id);

        return view('guru-edit-data-siswa', compact('student'));
    }

    public function update(Request $request, int $id)
    {
        $student = User::where('role', 'siswa')
            ->with('profile')
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:users,email,' . $student->id,
            'school_name' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ],
        [
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Update data akun
        $student->name = $validated['name'];
        $student->email = $validated['email'];

        // Update password jika diisi
        if (!empty($validated['password'])) {
            $student->password = $validated['password'];
        }

        $student->save();

        // Update nama sekolah
        $student->profile->update([
            'school_name' => $validated['school_name'],
        ]);

        return redirect()
            ->route('data.siswa')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $student = User::where('role', 'siswa')
            ->with('profile')
            ->findOrFail($id);

        // Hapus profil siswa
        $student->profile?->delete();

        // Hapus akun siswa
        $student->delete();

        return redirect()
            ->route('data.siswa')
            ->with('success', 'Akun siswa berhasil dihapus.');
    }

}
