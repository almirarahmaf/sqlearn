<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Course;
use App\Models\Badge;
use App\Models\Level;

class LevelController extends Controller
{
    public function create(Course $course)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Mengambil badge yang tersedia
        $badges = Badge::orderBy('name')->get();

        return view('guru-level-tambah', compact('course', 'badges'));
    }

    public function store(Request $request, Course $course)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Validasi input
        $validated = $request->validate([
            'order' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('levels', 'order')
                    ->where('course_id', $course->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'learning_objective' => ['nullable', 'string'],
            'badge_id' => [
                // 'required',
                'nullable',
                'exists:badges,id',
                Rule::unique('levels', 'badge_id'),
            ],
        ], [
            'order.required' => 'Nomor level wajib diisi.',
            'order.integer' => 'Nomor level harus berupa angka.',
            'order.min' => 'Nomor level minimal 1.',
            'order.unique' => 'Nomor level tersebut sudah digunakan dalam course ini.',
            'title.required' => 'Judul level wajib diisi.',
            'badge_id.required' => 'Badge level wajib dipilih.',
            'badge_id.exists' => 'Badge yang dipilih tidak valid.',
            'badge_id.unique' => 'Badge tersebut sudah digunakan oleh level lain.',
        ]);

        // Menyimpan level
        $level = DB::transaction(function () use ($course, $validated) {
            $level = $course->levels()->create($validated);

            $missionTypes = [
                'predict',
                'run',
                'investigate',
                'modify',
                'make',
            ];

            foreach ($missionTypes as $index => $type) {
                $level->missions()->create([
                    'type' => $type,
                    'description' => null,
                    'order' => $index + 1,
                ]);
            }

            return $level;
        });

        return redirect()
            ->route('detail.course', $course->id)
            ->with('success', 'Level berhasil ditambahkan.');
    }

    public function show(Course $course, Level $level)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Memastikan level merupakan bagian dari course tersebut
        abort_if($level->course_id !== $course->id, 404);

        // Mengambil data badge dan misi
        $level->load([
            'badge',
            'missions',
        ]);

        return view('guru-level-detail', compact('course', 'level'));
    }

    public function edit(Course $course, Level $level)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Memastikan level merupakan bagian dari course tersebut
        abort_if($level->course_id !== $course->id, 404);

        // Mengambil badge yang tersedia dan badge milik level ini
        $badges = Badge::where(function ($query) use ($level) {
            $query->whereDoesntHave('level')
                ->orWhere('id', $level->badge_id);
        })
            ->orderBy('name')
            ->get();

        return view('guru-level-edit', compact('course', 'level', 'badges'));
    }

    public function update(Request $request, Course $course, Level $level)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Memastikan level merupakan bagian dari course tersebut
        abort_if($level->course_id !== $course->id, 404);

        $validated = $request->validate([
            'order' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('levels', 'order')
                    ->where('course_id', $course->id)
                    ->ignore($level->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'learning_objective' => ['nullable', 'string'],
            'badge_id' => [
                'nullable',
                'exists:badges,id',
                Rule::unique('levels', 'badge_id')->ignore($level->id),
            ],
        ], [
            'order.required' => 'Nomor level wajib diisi.',
            'order.integer' => 'Nomor level harus berupa angka.',
            'order.min' => 'Nomor level minimal 1.',
            'order.unique' => 'Nomor level tersebut sudah digunakan dalam course ini.',
            'title.required' => 'Judul level wajib diisi.',
            'badge_id.exists' => 'Badge yang dipilih tidak valid.',
            'badge_id.unique' => 'Badge tersebut sudah digunakan oleh level lain.',
        ]);

        $level->update($validated);

        return redirect()
            ->route('detail.course', $course->id)
            ->with('success', 'Level berhasil diperbarui.');
    }

    public function destroy(Course $course, Level $level)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Memastikan level merupakan bagian dari course tersebut
        abort_if($level->course_id !== $course->id, 404);

        $level->delete();

        return redirect()
            ->route('detail.course', $course->id)
            ->with('success', 'Level berhasil dihapus.');
    }
}
