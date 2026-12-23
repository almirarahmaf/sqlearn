<section class="guru-evaluasi-section">
    <div class="container-fluid">
        {{-- Header --}}
        <div class="evaluasi-header">
            <div>
                <a href="{{ route('evaluasi') }}" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

                <h4>Edit Soal Evaluasi</h4>
                <p>{{ $evaluation->title }}</p>
            </div>
        </div>

        <div class="evaluasi-form-card">
            <form action="{{ route('update.soal.evaluasi', [$evaluation->id, $question->id]) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Pertanyaan --}}
                <div class="mb-4">
                    <label for="question" class="form-label">
                        Pertanyaan <span class="text-danger">*</span>
                    </label>

                    <textarea name="question" id="question"
                        class="form-control @error('question') is-invalid @enderror"
                        rows="4" required>{{ old('question', $question->question) }}</textarea>

                    @error('question')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pilihan Jawaban --}}
                @foreach (['a', 'b', 'c', 'd', 'e'] as $option)
                    <div class="mb-4">
                        <label for="option_{{ $option }}" class="form-label">
                            Pilihan {{ strtoupper($option) }}
                            <span class="text-danger">*</span>
                        </label>

                        <textarea name="option_{{ $option }}"
                            id="option_{{ $option }}"
                            class="form-control @error('option_' . $option) is-invalid @enderror"
                            rows="2" required>{{ old('option_' . $option, $question->{'option_' . $option}) }}</textarea>

                        @error('option_' . $option)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach

                {{-- Kunci Jawaban --}}
                <div class="mb-4">
                    <label for="correct_answer" class="form-label">
                        Kunci Jawaban <span class="text-danger">*</span>
                    </label>

                    <select name="correct_answer" id="correct_answer"
                        class="form-select @error('correct_answer') is-invalid @enderror"
                        required>

                        <option value="">Pilih Kunci Jawaban</option>

                        @foreach (['A', 'B', 'C', 'D', 'E'] as $answer)
                            <option value="{{ $answer }}"
                                {{ old('correct_answer', $question->correct_answer) == $answer ? 'selected' : '' }}>
                                {{ $answer }}
                            </option>
                        @endforeach
                    </select>

                    @error('correct_answer')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Form Actions --}}
                <div class="evaluasi-form-actions">
                    <a href="{{ route('evaluasi') }}" class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>