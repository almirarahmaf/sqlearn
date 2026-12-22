<div class="guru-mission-edit-section">
    <div class="container-fluid">
            {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('detail.mission', [$course->id, $level->id, $mission->id]) }}"
                class="back-link">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        {{-- Header --}}
        <div class="mission-edit-header">
            <div>
                <h4>Edit Misi {{ ucfirst($mission->type) }}</h4>
                <p>Kelola informasi, materi pembelajaran, query SQL, dan tantangan misi.</p>
            </div>
        </div>

        {{-- Form Edit Misi --}}
        <form action="{{ route('update.mission', [$course->id, $level->id, $mission->id]) }}"
            method="POST"
            class="mission-edit-form">

            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Informasi Misi --}}
            <div class="mission-edit-card">
                <div class="mission-edit-card-header">
                    <div>
                        <h5>Informasi Misi</h5>
                        <p>Atur informasi dasar tahapan pembelajaran PRIMM.</p>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahapan PRIMM</label>
                    <input type="text"
                        class="form-control bg-light"
                        value="{{ ucfirst($mission->type) }}"
                        readonly>

                    <small class="form-text">
                        Tahapan PRIMM ditentukan otomatis dan tidak dapat diubah.
                    </small>
                </div>

                <div>
                    <label for="description" class="form-label">
                        Deskripsi Misi
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan deskripsi misi...">{{ old('description', $mission->description) }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            {{-- Materi Pembelajaran --}}
            <div class="mission-edit-card">
                <div class="mission-edit-card-header">
                    <div>
                        <h5>Materi Pembelajaran</h5>
                        <p>Tambahkan materi berupa teks dan video untuk tahapan misi ini.</p>
                    </div>
                </div>

                <div id="missionContentsWrapper">

                    @forelse (old('contents', $mission->contents->toArray()) as $index => $content)
                        <div class="mission-content-form-item">

                            <div class="mission-form-item-header">
                                <h6>Materi <span class="content-number">{{ $index + 1 }}</span></h6>

                                <button type="button" class="btn-remove-content">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </div>

                            @if (!empty($content['id']))
                                <input type="hidden"
                                    name="contents[{{ $index }}][id]"
                                    value="{{ $content['id'] }}">
                            @endif

                            <input type="hidden"
                                name="contents[{{ $index }}][order]"
                                value="{{ $index + 1 }}">

                            <div class="mb-3">
                                <label class="form-label">
                                    Judul Materi <span class="mission-required">*</span>
                                </label>
                                <input type="text"
                                    name="contents[{{ $index }}][title]"
                                    class="form-control"
                                    value="{{ $content['title'] ?? '' }}"
                                    placeholder="Contoh: Pengenalan Perintah INSERT"
                                    required>

                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Isi Materi <span class="mission-required">*</span>
                                </label>
                                <textarea
                                    name="contents[{{ $index }}][content]"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Tuliskan materi pembelajaran..."
                                    required>{{ $content['content'] ?? '' }}</textarea>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div>
                                <label class="form-label">URL Video (Opsional)</label>
                                <input type="url"
                                    name="contents[{{ $index }}][video_url]"
                                    class="form-control"
                                    value="{{ $content['video_url'] ?? '' }}"
                                    placeholder="https://www.youtube.com/...">
                            </div>

                        </div>
                    @empty
                        <div class="mission-content-form-item">

                            <div class="mission-form-item-header">
                                <h6>Materi <span class="content-number">1</span></h6>

                                <button type="button" class="btn-remove-content">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </div>

                            <input type="hidden" name="contents[0][order]" value="1">

                            <div class="mb-3">
                                <label class="form-label">
                                    Judul Materi <span class="mission-required">*</span>
                                </label>
                                <input type="text"
                                    name="contents[0][title]"
                                    class="form-control"
                                    placeholder="Contoh: Pengenalan Perintah INSERT"
                                    required>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Isi Materi <span class="mission-required">*</span>
                                </label>
                                <textarea
                                    name="contents[0][content]"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Tuliskan materi pembelajaran..."
                                    required></textarea>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div>
                                <label class="form-label">URL Video (Opsional)</label>
                                <input type="url"
                                    name="contents[0][video_url]"
                                    class="form-control"
                                    placeholder="https://www.youtube.com/...">
                            </div>

                        </div>
                    @endforelse

                </div>

                <button type="button" id="btnAddContent" class="btn-add-mission-item">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Materi
                </button>
            </div>

            {{-- Query SQL --}}
            <div class="mission-edit-card">
                <div class="mission-edit-card-header">
                    <div>
                        <h5>Query SQL</h5>
                        <p>Tambahkan query SQL yang digunakan dalam tahapan misi ini.</p>
                    </div>
                </div>

                <div id="missionQueriesWrapper">

                    @forelse (old('queries', $mission->queries->toArray()) as $index => $query)
                        <div class="mission-query-form-item">

                            <div class="mission-form-item-header">
                                <h6>Query <span class="query-number">{{ $index + 1 }}</span></h6>

                                <button type="button" class="btn-remove-query">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </div>

                            @if (!empty($query['id']))
                                <input type="hidden"
                                    name="queries[{{ $index }}][id]"
                                    value="{{ $query['id'] }}">
                            @endif

                            <input type="hidden"
                                name="queries[{{ $index }}][order]"
                                value="{{ $index + 1 }}">

                            <div class="mb-3">
                                <label class="form-label">Judul Query</label>
                                <input type="text"
                                    name="queries[{{ $index }}][title]"
                                    class="form-control"
                                    value="{{ $query['title'] ?? '' }}"
                                    placeholder="Contoh: Query INSERT INTO">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea
                                    name="queries[{{ $index }}][description]"
                                    class="form-control"
                                    rows="2"
                                    placeholder="Jelaskan fungsi query ini...">{{ $query['description'] ?? '' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Query SQL <span class="mission-required">*</span>
                                </label>
                                <textarea
                                    name="queries[{{ $index }}][query_content]"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Tuliskan query SQL..."
                                    required>{{ $query['query_content'] ?? '' }}</textarea>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div>
                                <input type="hidden"
                                    name="queries[{{ $index }}][is_editable]"
                                    value="0">

                                <div class="form-check">
                                    <input type="checkbox"
                                        name="queries[{{ $index }}][is_editable]"
                                        id="queryEditable{{ $index }}"
                                        class="form-check-input"
                                        value="1"
                                        {{ filter_var($query['is_editable'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}>

                                    <label class="form-check-label"
                                        for="queryEditable{{ $index }}">
                                        Siswa dapat mengedit query
                                    </label>
                                </div>
                            </div>

                        </div>
                    @empty
                        <div class="mission-query-form-item">

                            <div class="mission-form-item-header">
                                <h6>Query <span class="query-number">1</span></h6>

                                <button type="button" class="btn-remove-query">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </div>

                            <input type="hidden" name="queries[0][order]" value="1">

                            <div class="mb-3">
                                <label class="form-label">Judul Query</label>
                                <input type="text"
                                    name="queries[0][title]"
                                    class="form-control"
                                    placeholder="Contoh: Query INSERT INTO">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea
                                    name="queries[0][description]"
                                    class="form-control"
                                    rows="2"
                                    placeholder="Jelaskan fungsi query ini..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Query SQL <span class="mission-required">*</span>
                                </label>
                                <textarea
                                    name="queries[0][query_content]"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Tuliskan query SQL..."
                                    required></textarea>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div>
                                <input type="hidden" name="queries[0][is_editable]" value="0">

                                <div class="form-check">
                                    <input type="checkbox"
                                        name="queries[0][is_editable]"
                                        id="queryEditable0"
                                        class="form-check-input"
                                        value="1"
                                        checked>

                                    <label class="form-check-label" for="queryEditable0">
                                        Siswa dapat mengedit query
                                    </label>
                                </div>
                            </div>

                        </div>
                    @endforelse

                </div>

                <button type="button" id="btnAddQuery" class="btn-add-mission-item">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Query
                </button>
            </div>

            {{-- Tantangan --}}
            <div class="mission-edit-card">
                <div class="mission-edit-card-header">
                    <div>
                        <h5>Tantangan</h5>
                        <p>Buat pertanyaan dan atur jawaban serta XP yang diperoleh siswa.</p>
                    </div>
                </div>

                <div id="missionChallengesWrapper">
                    @php
                        $databaseChallenges = $mission->challenges->values();
                        $oldChallenges = old('challenges');

                        if (is_array($oldChallenges)) {
                            $challengeRows = collect($oldChallenges)
                                ->values()
                                ->map(function ($challenge, $index) use ($databaseChallenges) {

                                    $submittedId = $challenge['id'] ?? null;

                                    if (!empty($submittedId)) {
                                        $matchingChallenge = $databaseChallenges
                                            ->firstWhere('id', (int) $submittedId);

                                        if ($matchingChallenge) {
                                            $challenge['id'] = $matchingChallenge->id;
                                        } elseif ($databaseChallenges->has($index)) {
                                            // Mengantisipasi ID lama yang tidak valid
                                            $challenge['id'] = $databaseChallenges[$index]->id;
                                        } else {
                                            unset($challenge['id']);
                                        }
                                    } else {
                                        unset($challenge['id']);
                                    }

                                    return $challenge;
                                });
                        } else {
                            $challengeRows = $databaseChallenges->map(
                                fn ($challenge) => $challenge->toArray()
                            );
                        }
                    @endphp

                    {{-- @forelse (old('challenges', $mission->challenges->toArray()) as $index => $challenge) --}}
                    @forelse ($challengeRows as $index => $challenge)
                        <div class="mission-challenge-form-item">

                            <div class="mission-form-item-header">
                                <h6>Tantangan <span class="challenge-number">{{ $index + 1 }}</span></h6>

                                <button type="button" class="btn-remove-challenge">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </div>

                            @if (!empty($challenge['id']))
                                <input type="hidden"
                                    name="challenges[{{ $index }}][id]"
                                    value="{{ $challenge['id'] }}">
                            @endif

                            <input type="hidden"
                                name="challenges[{{ $index }}][order]"
                                value="{{ $index + 1 }}">

                            <div class="mb-3">
                                <label class="form-label">
                                    Judul Tantangan <span class="mission-required">*</span>
                                </label>
                                <input type="text"
                                    name="challenges[{{ $index }}][title]"
                                    class="form-control"
                                    value="{{ $challenge['title'] ?? '' }}"
                                    placeholder="Contoh: Memahami Perintah INSERT"
                                    required>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Instruksi</label>
                                <textarea
                                    name="challenges[{{ $index }}][instruction]"
                                    class="form-control"
                                    rows="2"
                                    placeholder="Berikan petunjuk pengerjaan...">{{ $challenge['instruction'] ?? '' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Pertanyaan <span class="mission-required">*</span>
                                </label>
                                <textarea
                                    name="challenges[{{ $index }}][question]"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Tuliskan pertanyaan..."
                                    required>{{ $challenge['question'] ?? '' }}</textarea>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Jenis Pertanyaan <span class="mission-required">*</span>
                                </label>
                                <select
                                    name="challenges[{{ $index }}][question_type]"
                                    class="form-select challenge-question-type"
                                    required>
                                    <option value="text" {{ ($challenge['question_type'] ?? '') == 'text' ? 'selected' : '' }}>Text</option>
                                    <option value="boolean" {{ ($challenge['question_type'] ?? '') == 'boolean' ? 'selected' : '' }}>Boolean</option>
                                    <option value="single_choice" {{ ($challenge['question_type'] ?? '') == 'single_choice' ? 'selected' : '' }}>Single Choice</option>
                                    <option value="multiple_choice" {{ ($challenge['question_type'] ?? '') == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                </select>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilihan Jawaban</label>
                                <textarea
                                    name="challenges[{{ $index }}][options][]"
                                    class="form-control challenge-options"
                                    rows="3"
                                    placeholder="Masukkan setiap pilihan pada baris baru">{{ isset($challenge['options']) ? implode("\n", $challenge['options']) : '' }}</textarea>
                                <small class="form-text">Isi untuk jenis Boolean, Single Choice, atau Multiple Choice. Satu pilihan per baris.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jawaban Benar</label>
                                <textarea
                                    name="challenges[{{ $index }}][correct_answer][]"
                                    class="form-control challenge-correct-answer"
                                    rows="2"
                                    placeholder="Masukkan jawaban benar">{{ isset($challenge['correct_answer']) ? implode("\n", $challenge['correct_answer']) : '' }}</textarea>
                                <small class="form-text">Untuk Multiple Choice, masukkan setiap jawaban benar pada baris baru.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pembahasan</label>
                                <textarea
                                    name="challenges[{{ $index }}][explanation]"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Jelaskan jawaban dari tantangan ini...">{{ $challenge['explanation'] ?? '' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Petunjuk (Hint)</label>
                                <textarea
                                    name="challenges[{{ $index }}][hint_content]"
                                    class="form-control"
                                    rows="2"
                                    placeholder="Berikan petunjuk jika siswa mengalami kesulitan...">{{ $challenge['hint_content'] ?? '' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    XP Reward <span class="mission-required">*</span>
                                </label>
                                <input type="number"
                                    name="challenges[{{ $index }}][xp_reward]"
                                    class="form-control"
                                    min="0"
                                    value="{{ $challenge['xp_reward'] ?? 0 }}"
                                    required>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                        </div>
                    @empty
                        <div class="mission-challenge-form-item">

                            <div class="mission-form-item-header">
                                <h6>Tantangan <span class="challenge-number">1</span></h6>

                                <button type="button" class="btn-remove-challenge">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </div>

                            <input type="hidden" name="challenges[0][order]" value="1">

                            <div class="mb-3">
                                <label class="form-label">
                                    Judul Tantangan <span class="mission-required">*</span>
                                </label>
                                <input type="text"
                                    name="challenges[0][title]"
                                    class="form-control"
                                    placeholder="Contoh: Memahami Perintah INSERT"
                                    required>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Instruksi</label>
                                <textarea name="challenges[0][instruction]"
                                    class="form-control"
                                    rows="2"
                                    placeholder="Berikan petunjuk pengerjaan..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                   Pertanyaan <span class="mission-required">*</span>
                                </label>
                                <textarea name="challenges[0][question]"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Tuliskan pertanyaan..."
                                    required></textarea>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Jenis Pertanyaan <span class="mission-required">*</span>
                                </label>
                                <select
                                    name="challenges[0][question_type]"
                                    class="form-select challenge-question-type"
                                    required>
                                    <option value="text">Text</option>
                                    <option value="boolean">Boolean</option>
                                    <option value="single_choice">Single Choice</option>
                                    <option value="multiple_choice">Multiple Choice</option>
                                </select>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilihan Jawaban</label>
                                <textarea
                                    name="challenges[0][options][]"
                                    class="form-control challenge-options"
                                    rows="3"
                                    {{-- {{ isset($challenge['options']) ? implode("\n", $challenge['options']) : '' }} --}}
                                    placeholder="Masukkan setiap pilihan pada baris baru"></textarea>
                                <small class="form-text">Isi untuk jenis Boolean, Single Choice, atau Multiple Choice. Satu pilihan per baris.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jawaban Benar</label>
                                <textarea
                                    name="challenges[0][correct_answer][]"
                                    class="form-control challenge-correct-answer"
                                    rows="2"
                                    {{-- {{ isset($challenge['correct_answer']) ? implode("\n", $challenge['correct_answer']) : '' }} --}}
                                    placeholder="Masukkan jawaban benar"></textarea>
                                <small class="form-text">Untuk Multiple Choice, masukkan setiap jawaban benar pada baris baru.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pembahasan</label>
                                <textarea name="challenges[0][explanation]"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Jelaskan jawaban dari tantangan ini..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Petunjuk (Hint)</label>
                                <textarea name="challenges[0][hint_content]"
                                    class="form-control"
                                    rows="2"
                                    placeholder="Berikan petunjuk jika siswa mengalami kesulitan..."></textarea>
                            </div>

                            <div>
                                <label class="form-label">
                                    XP Reward <span class="mission-required">*</span>
                                </label>
                                <input type="number"
                                    name="challenges[0][xp_reward]"
                                    class="form-control"
                                    min="0"
                                    value="0"
                                    required>
                                <small class="mission-required-text">
                                    Bagian ini wajib diisi.
                                </small>
                            </div>

                        </div>
                    @endforelse

                </div>

                <button type="button" id="btnAddChallenge" class="btn-add-mission-item">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Tantangan
                </button>
            </div>

            {{-- Tombol Simpan --}}
            <div class="mission-edit-actions">
                <a href="{{ route('detail.mission', [$course->id, $level->id, $mission->id]) }}"
                    class="btn-cancel-mission">
                    Batal
                </a>

                <button type="submit" class="btn-save-mission">
                    {{-- <i class="bi bi-check-circle"></i> --}}
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>