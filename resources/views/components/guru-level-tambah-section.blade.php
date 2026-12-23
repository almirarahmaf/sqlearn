<section class="guru-level-section">

    <div class="container-fluid">
        {{-- Notifikasi Berhasil --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Tombol Kembali --}}
        <div class="mb-2">
            <a href="{{ route('detail.course', $course->id) }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        {{-- Header --}}
        <div class="level-form-header">
            <h4>Tambah Level</h4>
            <p>Tambahkan level pembelajaran untuk course {{ $course->title }}.</p>
        </div>

        {{-- Notifikasi Berhasil --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                Terdapat kesalahan pada pengisian form. Silakan periksa kembali.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Form Tambah Level --}}
        <div class="level-form-card">

            <form action="{{ route('level.proses', $course->id) }}" method="POST">

                @csrf

                {{-- Nomor Level --}}
                <div class="mb-3">
                    <label for="order" class="form-label">
                        Nomor Level <span class="text-danger">*</span>
                    </label>

                    <input
                        value="{{ old('order') }}"
                        type="number"
                        name="order"
                        id="order"
                        class="form-control"
                        placeholder="Contoh: 1"
                        min="1"
                        required
                    >
                    @error('order')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Judul Level --}}
                <div class="mb-3">
                    <label for="title" class="form-label">
                        Judul Level <span class="text-danger">*</span>
                    </label>

                    <input
                        value="{{ old('title') }}"
                        type="text"
                        name="title"
                        id="title"
                        class="form-control"
                        placeholder="Masukkan judul level"
                        required
                    >
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label for="description" class="form-label">
                        Deskripsi Level
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan deskripsi level"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tujuan Pembelajaran --}}
                <div class="mb-3">
                    <label for="learning_objective" class="form-label">
                        Tujuan Pembelajaran
                    </label>

                    <textarea
                        name="learning_objective"
                        id="learning_objective"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan tujuan pembelajaran"
                    >{{ old('learning_objective') }}</textarea>
                    @error('learning_objective')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Pilih Badge --}}
                <div class="mb-4">
                    <label for="badge_id" class="form-label">
                        Badge Level <span class="text-danger">*</span>
                    </label>

                    <select
                        name="badge_id"
                        id="badge_id"
                        class="form-select"
                    >
                        <option value="" {{ old('badge_id') ? '' : 'selected' }}>
                            Tanpa Badge
                        </option>

                        @foreach ($badges as $badge)
                            <option value="{{ $badge->id }}"
                                {{ old('badge_id') == $badge->id ? 'selected' : '' }}>
                                {{ $badge->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('badge_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="level-form-actions">
                    <a href="{{ route('detail.course', $course->id) }}" class="btn btn-light">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        {{-- <i class="bi bi-plus-lg me-1"></i> --}}
                        Simpan Level
                    </button>
                </div>

            </form>

        </div>

    </div>

</section>