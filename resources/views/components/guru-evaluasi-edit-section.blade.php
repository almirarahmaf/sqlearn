<section class="guru-evaluasi-section">
    <div class="container-fluid">

        {{-- Back Link --}}
        <a href="{{ route('evaluasi') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        {{-- Header --}}
        <div class="evaluasi-header">
            <div>
                <h4>Edit Evaluasi</h4>
                <p>Perbarui informasi evaluasi pembelajaran.</p>
            </div>
        </div>

        {{-- Form --}}
        <div class="evaluasi-form-card">

            <form action="{{ route('update.evaluasi', $evaluation->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Course --}}
                <div class="mb-4">
                    <label for="course_id" class="form-label">
                        Course <span class="text-danger">*</span>
                    </label>

                    <select name="course_id" id="course_id"
                        class="form-select @error('course_id') is-invalid @enderror"
                        required>

                        <option value="">Pilih Course</option>

                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}"
                                {{ old('course_id', $evaluation->course_id) == $course->id ? 'selected' : '' }}>
                                {{ $course->title }}
                            </option>
                        @endforeach

                    </select>

                    @error('course_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Judul Evaluasi --}}
                <div class="mb-4">
                    <label for="title" class="form-label">
                        Judul Evaluasi <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="title" id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $evaluation->title) }}"
                        placeholder="Contoh: Pretest DML"
                        required>

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label for="description" class="form-label">
                        Deskripsi <span class="text-muted">(Opsional)</span>
                    </label>

                    <textarea name="description" id="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        placeholder="Tuliskan deskripsi singkat evaluasi...">{{ old('description', $evaluation->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Form Actions --}}
                <div class="evaluasi-form-actions">

                    <a href="{{ route('evaluasi') }}" class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        {{-- <i class="bi bi-save me-2"></i> --}}
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>
</section>