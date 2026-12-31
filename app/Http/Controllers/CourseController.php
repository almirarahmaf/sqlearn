<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Level;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    // Menampilkan daftar course
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $courses = $user->courses()
            ->withCount('levels')
            ->latest()
            ->paginate(5);

        return view('guru-course', compact('courses'));
    }

    // Menampilkan form tambah course
    public function create()
    {
        return view('guru-course-tambah');
    }

    // Menyimpan course baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'status' => 'required|in:draft,published',
        ], [
            'title.required' => 'Judul course wajib diisi.',
            'title.max' => 'Judul course maksimal 255 karakter.',
            'thumbnail.image' => 'File harus berupa gambar.',
            'thumbnail.mimes' => 'Format gambar harus PNG, JPG, atau JPEG.',
            'thumbnail.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.required' => 'Status course wajib dipilih.',
            'status.in' => 'Status course tidak valid.',
        ]);

        // Menyimpan thumbnail
        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');

            $thumbnailName = time() . '_' . uniqid() . '.' . $thumbnail->extension();

            $thumbnail->move(
                public_path('assets/images/courses'),
                $thumbnailName
            );

            $thumbnailPath = 'assets/images/courses/' . $thumbnailName;
        }

        // Menyimpan data course
        Course::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('course')
            ->with('success', 'Course berhasil ditambahkan.');
    }

    // Menampilkan detail course
    public function show(Course $course)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Mengambil data level berdasarkan course
        $course->loadCount('levels');

        $levels = $course->levels()
            ->with('badge')
            ->orderBy('order')
            ->get();

        return view('guru-course-detail', compact('course', 'levels'));
    }

    // Menampilkan form edit course
    public function edit(Course $course)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        return view('guru-course-edit', compact('course'));
    }

    // Memperbarui course
    public function update(Request $request, Course $course)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Validasi data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'status' => 'required|in:draft,published',
        ], [
            'title.required' => 'Judul course wajib diisi.',
            'title.max' => 'Judul course maksimal 255 karakter.',
            'thumbnail.image' => 'File harus berupa gambar.',
            'thumbnail.mimes' => 'Format gambar harus PNG, JPG, atau JPEG.',
            'thumbnail.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.required' => 'Status course wajib dipilih.',
            'status.in' => 'Status course tidak valid.',
        ]);

        // Menggunakan thumbnail lama jika tidak ada gambar baru
        $thumbnailPath = $course->thumbnail;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');

            $thumbnailName = time() . '_' . uniqid() . '.' . $thumbnail->extension();

            $thumbnail->move(
                public_path('assets/images/courses'),
                $thumbnailName
            );

            $thumbnailPath = 'assets/images/courses/' . $thumbnailName;

            // Menghapus thumbnail lama
            if ($course->thumbnail && file_exists(public_path($course->thumbnail))) {
                unlink(public_path($course->thumbnail));
            }
        }

        // Memperbarui data course
        $course->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('course')
            ->with('success', 'Course berhasil diperbarui.');
    }

    // Menghapus course
    public function destroy(Course $course)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Hapus thumbnail dari folder public
        if ($course->thumbnail) {
            $thumbnailPath = public_path($course->thumbnail);

            if (file_exists($thumbnailPath)) {
                unlink($thumbnailPath);
            }
        }

        // Hapus data course
        $course->delete();

        return redirect()
            ->route('course')
            ->with('success', 'Course berhasil dihapus.');
    }

    // ====================
    // SISWA
    // ====================

    // Menampilkan daftar course untuk siswa
    public function indexSiswa(Request $request)
    {
        $search = $request->input('search');

        $courses = Course::where('status', 'published')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->withCount('levels')
            ->oldest()
            ->paginate(6)
            ->withQueryString();

        return view('siswa-course', compact('courses', 'search'));
    }

    // Menampilkan detail course untuk siswa
    public function showSiswa(Course $course)
    {
        // Siswa hanya boleh mengakses course yang sudah dipublikasikan
        abort_if($course->status !== 'published', 404);

        $course->loadCount('levels');

        $levels = $course->levels()
            ->with('badge')
            ->withCount('missions')
            ->orderBy('order')
            ->get();

        return view('siswa-course-detail', compact('course', 'levels'));
    }

    // Menampilkan detail level untuk siswa
    public function showLevelSiswa(Course $course, Level $level)
    {
        // Siswa hanya boleh mengakses course yang sudah dipublikasikan
        abort_if($course->status !== 'published', 404);

        // Memastikan level merupakan bagian dari course
        abort_if($level->course_id !== $course->id, 404);

        // Mengambil data badge dan jumlah misi
        $level->load('badge');
        $level->loadCount('missions');

        // Mengambil daftar misi beserta jumlah challenge
        $missions = $level->missions()
            ->withCount('challenges')
            ->orderBy('order')
            ->get();

        return view('siswa-level-detail', compact(
            'course',
            'level',
            'missions'
        ));
    }
}