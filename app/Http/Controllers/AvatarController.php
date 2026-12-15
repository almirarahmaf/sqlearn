<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

use App\Models\Avatar;

class AvatarController extends Controller
{
    // Menampilkan halaman avatar
    public function index()
    {
        $avatars = Avatar::latest()->paginate(12);

        return view('guru-avatar', compact('avatars'));
    }

    // Menampilkan halaman tambah avatar
    public function create()
    {
        return view('guru-avatar-tambah');
    }

    // Proses menambahkan avatar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:avatars,name',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama avatar wajib diisi.',
            'name.unique' => 'Nama avatar sudah digunakan. Silakan gunakan nama lain.',
            'name.max' => 'Nama avatar maksimal 100 karakter.',
            'image.required' => 'Gambar avatar wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $image = $request->file('image');

        // Membuat nama file unik
        $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();

        // Menyimpan gambar
        $image->move(
            public_path('assets/images/avatars'),
            $imageName
        );

        // Menyimpan data ke database
        Avatar::create([
            'name' => $validated['name'],
            'image_path' => 'assets/images/avatars/' . $imageName,
            'is_active' => true,
        ]);

        return redirect()
            ->route('avatar')
            ->with('success', 'Avatar berhasil ditambahkan.');
    }

    // Menampilkan halaman edit avatar
    public function edit(Avatar $avatar)
    {
        return view('guru-avatar-edit', compact('avatar'));
    }

    // Proses memperbarui avatar
    public function update(Request $request, Avatar $avatar)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('avatars', 'name')->ignore($avatar->id),
            ],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama avatar wajib diisi.',
            'name.unique' => 'Nama avatar sudah digunakan. Silakan gunakan nama lain.',
            'name.max' => 'Nama avatar maksimal 100 karakter.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Menyimpan nama avatar
        $avatar->name = $validated['name'];

        // Jika guru mengunggah gambar baru
        if ($request->hasFile('image')) {

            $oldImage = public_path($avatar->image_path);

            $image = $request->file('image');
            $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();

            $image->move(
                public_path('assets/images/avatars'),
                $imageName
            );

            $avatar->image_path = 'assets/images/avatars/' . $imageName;

            // Menghapus gambar lama
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
        }

        $avatar->save();

        return redirect()
            ->route('avatar')
            ->with('success', 'Avatar berhasil diperbarui.');
    }

    // Menghapus avatar
    public function destroy(Avatar $avatar)
    {
        // Memeriksa apakah avatar sedang digunakan
        if ($avatar->profiles()->exists()) {
            return redirect()
                ->route('avatar')
                ->with('error', 'Avatar tidak dapat dihapus karena sedang digunakan oleh siswa.');
        }

        // Menghapus file gambar
        $imagePath = public_path($avatar->image_path);

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        // Menghapus data avatar
        $avatar->delete();

        return redirect()
            ->route('avatar')
            ->with('success', 'Avatar berhasil dihapus.');
    }

    // Mengganti status avatar
    // public function toggleStatus(Avatar $avatar)
    // {
    //     $avatar->is_active = !$avatar->is_active;
    //     $avatar->save();

    //     return redirect()->route('avatar')->with(
    //         'success',
    //         $avatar->is_active
    //             ? 'Avatar berhasil diaktifkan.'
    //             : 'Avatar berhasil dinonaktifkan.'
    //     );
    // }

}
