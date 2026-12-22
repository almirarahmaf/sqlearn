<section class="guru-level-edit-section">
    <div class="container-fluid">

        {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('detail.course', $course->id) }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Header --}}
        <div class="level-header">
            <div>
                <h4>Edit Level</h4>
                <p>Perbarui informasi level pembelajaran.</p>
            </div>
        </div>

        {{-- Form Edit Level --}}
        <div class="level-form-card">
            <form action="{{ route('update.level', [$course->id, $level->id]) }}"
                method="POST">
                @csrf
                @method('PUT')

                {{-- Nomor Level --}}
                <div class="mb-3">
                    <label for="order" class="form-label">Nomor Level</label>
                    <input type="number"
                        name="order"
                        id="order"
                        class="form-control"
                        value="{{ old('order', $level->order) }}"
                        min="1"
                        required>
                    @error('order')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Judul Level --}}
                <div class="mb-3">
                    <label for="title" class="form-label">Judul Level</label>
                    <input type="text"
                        name="title"
                        id="title"
                        class="form-control"
                        value="{{ old('title', $level->title) }}"
                        required>
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description"
                        id="description"
                        class="form-control"
                        rows="3">{{ old('description', $level->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tujuan Pembelajaran --}}
                <div class="mb-3">
                    <label for="learning_objective" class="form-label">
                        Tujuan Pembelajaran
                    </label>
                    <textarea name="learning_objective"
                        id="learning_objective"
                        class="form-control"
                        rows="3">{{ old('learning_objective', $level->learning_objective) }}</textarea>
                    @error('learning_objective')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Badge --}}
                <div class="mb-4">
                    <label for="badge_id" class="form-label">Badge Level</label>
                    <select name="badge_id" id="badge_id" class="form-select">
                        <option value="">Tanpa Badge</option>

                        @foreach ($badges as $badge)
                            <option value="{{ $badge->id }}"
                                {{ old('badge_id', $level->badge_id) == $badge->id ? 'selected' : '' }}>
                                {{ $badge->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('badge_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('detail.course', $course->id) }}"
                        class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>