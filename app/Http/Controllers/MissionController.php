<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Course;
use App\Models\Level;
use App\Models\Mission;

class MissionController extends Controller
{
    public function show(Course $course, Level $level, Mission $mission)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Memastikan level berada di dalam course
        abort_unless($level->course_id === $course->id, 404);

        // Memastikan misi berada di dalam level
        abort_unless($mission->level_id === $level->id, 404);

        // Mengambil seluruh data yang dibutuhkan
        $mission->load([
            'contents',
            'queries',
            'challenges',
        ]);

        return view('guru-mission-detail', compact(
            'course',
            'level',
            'mission'
        ));
    }

    public function edit(Course $course, Level $level, Mission $mission)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Memastikan level berada di dalam course
        abort_unless($level->course_id === $course->id, 404);

        // Memastikan misi berada di dalam level
        abort_unless($mission->level_id === $level->id, 404);

        // Mengambil seluruh data misi
        $mission->load([
            'contents',
            'queries',
            'challenges',
        ]);

        // dd($mission->challenges->pluck('id')->all());

        return view('guru-mission-edit', compact(
            'course',
            'level',
            'mission'
        ));
    }

    public function update(Request $request, Course $course, Level $level, Mission $mission)
    {
        // Memastikan course milik guru yang sedang login
        abort_if($course->user_id !== Auth::id(), 403);

        // Memastikan level berada di dalam course
        abort_unless($level->course_id === $course->id, 404);

        // Memastikan misi berada di dalam level
        abort_unless($mission->level_id === $level->id, 404);

        // Validasi data
        $validated = $request->validate([
            'description' => ['nullable', 'string'],

            // Materi
            'contents' => ['required', 'array', 'min:1'],
            'contents.*.id' => ['nullable', 'integer'],
            'contents.*.title' => ['required', 'string', 'max:255'],
            'contents.*.content' => ['required', 'string'],
            'contents.*.video_url' => ['nullable', 'url', 'max:255'],
            'contents.*.order' => ['required', 'integer', 'min:1'],

            // Query SQL
            'queries' => ['required', 'array', 'min:1'],
            'queries.*.id' => ['nullable', 'integer'],
            'queries.*.title' => ['nullable', 'string', 'max:255'],
            'queries.*.description' => ['nullable', 'string'],
            'queries.*.query_content' => ['required', 'string'],
            'queries.*.is_editable' => ['nullable', 'boolean'],
            'queries.*.order' => ['required', 'integer', 'min:1'],

            // Tantangan
            'challenges' => ['required', 'array', 'min:1'],
            'challenges.*.id' => ['nullable', 'integer'],
            'challenges.*.title' => ['required', 'string', 'max:255'],
            'challenges.*.instruction' => ['nullable', 'string'],
            'challenges.*.question' => ['required', 'string'],
            'challenges.*.question_type' => [
                'required',
                'in:text,boolean,single_choice,multiple_choice',
            ],
            'challenges.*.options' => ['nullable', 'array'],
            'challenges.*.correct_answer' => ['nullable', 'array'],
            'challenges.*.explanation' => ['nullable', 'string'],
            'challenges.*.xp_reward' => ['required', 'integer', 'min:0'],
            'challenges.*.hint_content' => ['nullable', 'string'],
            'challenges.*.order' => ['required', 'integer', 'min:1'],
        ]);

        // Validasi pilihan dan jawaban berdasarkan jenis pertanyaan
        $errors = [];

        foreach ($request->input('challenges', []) as $index => $challenge) {

            $type = $challenge['question_type'] ?? null;

            if (in_array($type, ['boolean', 'single_choice', 'multiple_choice'])) {

                $options = array_filter(
                    $challenge['options'] ?? [],
                    fn ($value) => trim($value) !== ''
                );

                $correctAnswers = array_filter(
                    $challenge['correct_answer'] ?? [],
                    fn ($value) => trim($value) !== ''
                );

                if (empty($options)) {
                    $errors["challenges.$index.options"] =
                        "Pilihan jawaban pada tantangan " . ($index + 1) . " wajib diisi.";
                }

                if (empty($correctAnswers)) {
                    $errors["challenges.$index.correct_answer"] =
                        "Jawaban benar pada tantangan " . ($index + 1) . " wajib diisi.";
                }
            }
        }

        if (!empty($errors)) {
            throw \Illuminate\Validation\ValidationException::withMessages($errors);
        }

        DB::transaction(function () use ($mission, $validated) {

            // Memperbarui deskripsi misi
            $mission->update([
                'description' => $validated['description'] ?? null,
            ]);

            // =====================================
            // MENYIMPAN MATERI PEMBELAJARAN
            // =====================================

            $contents = $validated['contents'];

            $contentIds = collect($contents)
                ->pluck('id')
                ->filter()
                ->unique()
                ->values();

            // Memastikan ID materi benar-benar milik misi ini
            if ($mission->contents()->whereIn('id', $contentIds)->count() !== $contentIds->count()) {
                abort(404);
            }

            // Menghapus materi yang sudah dihapus dari formulir
            $mission->contents()
                ->whereNotIn('id', $contentIds)
                ->delete();

            // Menggeser urutan sementara agar tidak bentrok dengan unique index
            $mission->contents()->increment('order', 100000);

            foreach ($contents as $content) {
                $data = [
                    'title' => $content['title'],
                    'content' => $content['content'],
                    'video_url' => $content['video_url'] ?? null,
                    'order' => $content['order'],
                ];

                if (!empty($content['id'])) {
                    $mission->contents()
                        ->where('id', $content['id'])
                        ->update($data);
                } else {
                    $mission->contents()->create($data);
                }
            }

            // =====================================
            // MENYIMPAN QUERY SQL
            // =====================================

            $queries = $validated['queries'];

            $queryIds = collect($queries)
                ->pluck('id')
                ->filter()
                ->unique()
                ->values();

            // Memastikan ID query benar-benar milik misi ini
            if ($mission->queries()->whereIn('id', $queryIds)->count() !== $queryIds->count()) {
                abort(404);
            }

            // Menghapus query yang sudah dihapus dari formulir
            $mission->queries()
                ->whereNotIn('id', $queryIds)
                ->delete();

            // Menggeser urutan sementara
            $mission->queries()->increment('order', 100000);

            foreach ($queries as $query) {
                $data = [
                    'title' => $query['title'] ?? null,
                    'description' => $query['description'] ?? null,
                    'query_content' => $query['query_content'],
                    'is_editable' => $query['is_editable'] ?? false,
                    'order' => $query['order'],
                ];

                if (!empty($query['id'])) {
                    $mission->queries()
                        ->where('id', $query['id'])
                        ->update($data);
                } else {
                    $mission->queries()->create($data);
                }
            }

            // =====================================
            // MENYIMPAN TANTANGAN
            // =====================================

            $challenges = $validated['challenges'];

            // dd(
            //     json_encode($challenges, JSON_PRETTY_PRINT)
            // );

            $challengeIds = collect($challenges)
                ->pluck('id')
                ->filter()
                ->unique()
                ->values();

            // dd(
            //     'challenge_ids: ' . json_encode($challengeIds->all()),
            //     'database_challenge_ids: ' . json_encode($mission->challenges()->pluck('id')->all())
            // );

            // Memastikan ID tantangan benar-benar milik misi ini
            if (
                $mission->challenges()->whereIn('id', $challengeIds)->count()
                !== $challengeIds->count()
            ) {
                abort(404);
            }

            // Mengidentifikasi tantangan yang dihapus dari formulir
            $removedChallenges = $mission->challenges()
                ->whereNotIn('id', $challengeIds)
                ->get();

            // Memastikan tantangan yang dihapus belum pernah dijawab siswa
            foreach ($removedChallenges as $challenge) {
                if ($challenge->studentAnswers()->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'challenges' => 'Tantangan "' . $challenge->title .
                            '" sudah pernah dikerjakan siswa sehingga tidak dapat dihapus.',
                    ]);
                }
            }

            // Menghapus tantangan yang belum memiliki riwayat jawaban
            foreach ($removedChallenges as $challenge) {
                $challenge->delete();
            }

            // Menggeser urutan sementara agar tidak bentrok dengan unique index
            $mission->challenges()->increment('order', 100000);

            // Menyimpan setiap tantangan
            foreach ($challenges as $challenge) {

                // Mengubah teks pilihan dan jawaban menjadi array
                $splitLines = function ($values) {
                    return collect($values ?? [])
                        ->flatMap(fn ($value) => preg_split('/\r\n|\r|\n/', $value))
                        ->map(fn ($value) => trim($value))
                        ->filter(fn ($value) => $value !== '')
                        ->values()
                        ->all();
                };

                $options = $splitLines($challenge['options'] ?? []);
                $correctAnswer = $splitLines($challenge['correct_answer'] ?? []);

                $data = [
                    'title' => $challenge['title'],
                    'instruction' => $challenge['instruction'] ?? null,
                    'question' => $challenge['question'],
                    'question_type' => $challenge['question_type'],
                    'options' => count($options) ? $options : null,
                    'correct_answer' => count($correctAnswer) ? $correctAnswer : null,
                    'explanation' => $challenge['explanation'] ?? null,
                    'hint_content' => $challenge['hint_content'] ?? null,
                    'xp_reward' => $challenge['xp_reward'],
                    'order' => $challenge['order'],
                ];

                if (!empty($challenge['id'])) {
                    $mission->challenges()
                        ->where('id', $challenge['id'])
                        ->update($data);
                } else {
                    $mission->challenges()->create($data);
                }
            }
        });

        return redirect()
            ->route('detail.mission', [$course->id, $level->id, $mission->id])
            ->with('success', 'Misi berhasil diperbarui.');
    }
}