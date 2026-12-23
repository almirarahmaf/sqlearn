<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Evaluation;
use App\Models\EvaluationQuestion;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EvaluationController extends Controller
{
    // Menampilkan evaluasi
    public function index()
    {
        $evaluations = Evaluation::whereHas('course', function ($query) {
            $query->where('user_id', Auth::id());
        })
            ->with('course')
            ->withCount('questions')
            ->latest()
            ->get();

        return view('guru-evaluasi', compact('evaluations'));
    }

    // Menampilkan Form Tambah Evaluasi
    public function create()
    {
        $courses = Course::where('user_id', Auth::id())
            ->orderBy('title')
            ->get();

        return view('guru-evaluasi-tambah', compact('courses'));
    }

    // Menyimpan Evaluasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::exists('courses', 'id')
                    ->where('user_id', Auth::id()),
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ], [
            'course_id.required' => 'Course wajib dipilih.',
            'course_id.exists' => 'Course tidak valid atau bukan milik kamu.',
            'title.required' => 'Judul evaluasi wajib diisi.',
            'title.max' => 'Judul evaluasi maksimal 255 karakter.',
        ]);

        Evaluation::create([
            'course_id' => $validated['course_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_published' => false,
        ]);

        return redirect()
            ->route('evaluasi')
            ->with('success', 'Evaluasi berhasil ditambahkan.');
    }

    // Mengedit evaluasi
    public function edit(Evaluation $evaluation)
    {
        // Memastikan evaluasi milik guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        $courses = Course::where('user_id', Auth::id())
            ->orderBy('title')
            ->get();

        return view('guru-evaluasi-edit', compact('evaluation', 'courses'));
    }

    // Proses edit evaluasi
    public function update(Request $request, Evaluation $evaluation)
    {
        // Memastikan evaluasi milik guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        // Validasi data
        $validated = $request->validate([
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::exists('courses', 'id')->where('user_id', Auth::id()),
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ], [
            'course_id.required' => 'Course wajib dipilih.',
            'course_id.exists' => 'Course tidak valid atau bukan milik kamu.',
            'title.required' => 'Judul evaluasi wajib diisi.',
            'title.max' => 'Judul evaluasi maksimal 255 karakter.',
        ]);

        // Memperbarui data evaluasi
        $evaluation->update([
            'course_id' => $validated['course_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('evaluasi')
            ->with('success', 'Evaluasi berhasil diperbarui.');
    }

    // Mengubah status publikasi evaluasi
    public function togglePublish(Evaluation $evaluation)
    {
        // Memastikan evaluasi milik guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        // Evaluasi harus memiliki minimal satu soal
        if ($evaluation->questions()->count() === 0) {
            return redirect()
                ->route('detail.evaluasi', $evaluation->id)
                ->with('error', 'Evaluasi belum bisa dipublikasikan karena belum memiliki soal.');
        }

        // Mengubah status publikasi
        $evaluation->update([
            'is_published' => !$evaluation->is_published,
        ]);

        $message = $evaluation->is_published
            ? 'Evaluasi berhasil dipublikasikan.'
            : 'Publikasi evaluasi berhasil dibatalkan.';

        return redirect()
            ->route('detail.evaluasi', $evaluation->id)
            ->with('success', $message);
    }

    // Menghapus evaluasi
    public function destroy(Evaluation $evaluation)
    {
        // Memastikan evaluasi milik guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        // Menghapus evaluasi
        $evaluation->delete();

        return redirect()->route('evaluasi')
            ->with('success', 'Evaluasi berhasil dihapus.');
    }

    // Menampilkan form tambah soal evaluasi
    public function createQuestion(Evaluation $evaluation)
    {
        // Memastikan evaluasi milik course guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        return view('guru-evaluasi-tambah-soal', compact('evaluation'));
    }

    // Menyimpan soal evaluasi
    public function storeQuestion(Request $request, Evaluation $evaluation)
    {
        // Memastikan evaluasi milik course guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'option_e' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D,E',
        ], [
            'question.required' => 'Pertanyaan wajib diisi.',
            'option_a.required' => 'Pilihan A wajib diisi.',
            'option_b.required' => 'Pilihan B wajib diisi.',
            'option_c.required' => 'Pilihan C wajib diisi.',
            'option_d.required' => 'Pilihan D wajib diisi.',
            'option_e.required' => 'Pilihan E wajib diisi.',
            'correct_answer.required' => 'Kunci jawaban wajib dipilih.',
            'correct_answer.in' => 'Kunci jawaban tidak valid.',
        ]);

        $evaluation->questions()->create([
            'question' => $validated['question'],
            'option_a' => $validated['option_a'],
            'option_b' => $validated['option_b'],
            'option_c' => $validated['option_c'],
            'option_d' => $validated['option_d'],
            'option_e' => $validated['option_e'],
            'correct_answer' => $validated['correct_answer'],
            'position' => $evaluation->questions()->count() + 1,
        ]);

        return redirect()->route('detail.evaluasi', $evaluation->id)
            ->with('success', 'Soal evaluasi berhasil ditambahkan.');
    }

    // Menampilkan detail evaluasi
    public function show(Evaluation $evaluation)
    {
        // Memastikan evaluasi milik course guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        $evaluation->load([
            'course',
            'questions' => function ($query) {
                $query->orderBy('position');
            },
        ]);

        return view('guru-evaluasi-detail', compact('evaluation'));
    }

    // Mengedit pertanyaan
    public function editQuestion(Evaluation $evaluation, EvaluationQuestion $question)
    {
        // Memastikan evaluasi milik guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        // Memastikan soal termasuk dalam evaluasi tersebut
        abort_unless($question->evaluation_id === $evaluation->id, 404);

        return view('guru-evaluasi-edit-soal', compact('evaluation', 'question'));
    }

    public function updateQuestion(Request $request, Evaluation $evaluation, EvaluationQuestion $question)
    {
        // Memastikan evaluasi milik guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        // Memastikan soal termasuk dalam evaluasi tersebut
        abort_unless($question->evaluation_id === $evaluation->id, 404);

        // Validasi data
        $validated = $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'option_e' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D,E',
        ], [
            'question.required' => 'Pertanyaan wajib diisi.',
            'option_a.required' => 'Pilihan A wajib diisi.',
            'option_b.required' => 'Pilihan B wajib diisi.',
            'option_c.required' => 'Pilihan C wajib diisi.',
            'option_d.required' => 'Pilihan D wajib diisi.',
            'option_e.required' => 'Pilihan E wajib diisi.',
            'correct_answer.required' => 'Kunci jawaban wajib dipilih.',
            'correct_answer.in' => 'Kunci jawaban tidak valid.',
        ]);

        // Memperbarui data soal
        $question->update($validated);

        return redirect()->route('detail.evaluasi', $evaluation->id)
            ->with('success', 'Soal evaluasi berhasil diperbarui.');
    }

    // Menghapus soal
    public function destroyQuestion(Evaluation $evaluation, EvaluationQuestion $question)
    {
        // Memastikan evaluasi milik guru yang sedang login
        abort_if($evaluation->course->user_id !== Auth::id(), 403);

        // Memastikan soal termasuk dalam evaluasi tersebut
        abort_unless($question->evaluation_id === $evaluation->id, 404);

        // Menghapus soal
        $question->delete();

        return redirect()->route('detail.evaluasi', $evaluation->id)
            ->with('success', 'Soal evaluasi berhasil dihapus.');
    }
}