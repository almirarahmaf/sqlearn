<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

use App\Models\Badge;

class BadgeController extends Controller
{
    // Menampilkan halaman badge
    public function index()
    {
        $badges = Badge::latest()->paginate(12);

        return view('guru-badge', compact('badges'));
    }

    // Menampilkan halaman tambah badge
    public function create()
    {
        return view('guru-badge-tambah');
    }

    // Proses menambahkan badge
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:badges,name',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:png|max:2048',
        ], [
            'name.required' => 'Nama badge wajib diisi.',
            'name.unique' => 'Nama badge sudah digunakan. Silakan gunakan nama lain.',
            'name.max' => 'Nama badge maksimal 100 karakter.',
            'description.string' => 'Deskripsi badge harus berupa teks.',
            'image.required' => 'Gambar badge wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus PNG.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $image = $request->file('image');

        // Membuat nama file unik
        $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();

        // Menyimpan gambar
        $image->move(
            public_path('assets/images/badges'),
            $imageName
        );

        // Menyimpan data ke database
        Badge::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'image_path' => 'assets/images/badges/' . $imageName,
        ]);

        return redirect()
            ->route('badge')
            ->with('success', 'Badge berhasil ditambahkan.');
    }

    // Menampilkan halaman edit badge
    public function edit(Badge $badge)
    {
        return view('guru-badge-edit', compact('badge'));
    }

    // Proses memperbarui badge
    public function update(Request $request, Badge $badge)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('badges', 'name')->ignore($badge->id),
            ],
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:png|max:2048',
        ], [
            'name.required' => 'Nama badge wajib diisi.',
            'name.unique' => 'Nama badge sudah digunakan. Silakan gunakan nama lain.',
            'name.max' => 'Nama badge maksimal 100 karakter.',
            'description.string' => 'Deskripsi badge harus berupa teks.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus PNG.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Menyimpan nama dan deskripsi badge
        $badge->name = $validated['name'];
        $badge->description = $validated['description'] ?? null;

        // Jika guru mengunggah gambar baru
        if ($request->hasFile('image')) {

            $oldImage = public_path($badge->image_path);

            $image = $request->file('image');
            $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();

            $image->move(
                public_path('assets/images/badges'),
                $imageName
            );

            $badge->image_path = 'assets/images/badges/' . $imageName;

            // Menghapus gambar lama
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
        }

        $badge->save();

        return redirect()
            ->route('badge')
            ->with('success', 'Badge berhasil diperbarui.');
    }

    // Menghapus badge
    public function destroy(Badge $badge)
    {
        // Menghapus file gambar
        $imagePath = public_path($badge->image_path);

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        // Menghapus data badge
        $badge->delete();

        return redirect()
            ->route('badge')
            ->with('success', 'Badge berhasil dihapus.');
    }
}
