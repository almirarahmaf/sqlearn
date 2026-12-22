
<section class="guru-course-section">
    <div class="container-fluid">

        {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('course') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Header --}}
        <div class="course-header">
            <div>
                <h4>Edit Course</h4>
                <p>Perbarui informasi course pembelajaran SQLearn.</p>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="course-form-card">

            <form action="{{ route('update.course', $course->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- Preview Thumbnail --}}
                    <div class="col-md-5">

                        <label class="form-label">
                            Thumbnail Course
                        </label>

                        <div class="row g-3">

                            {{-- Thumbnail Saat Ini --}}
                            <div class="col-6">
                                <div class="course-upload-area course-upload-compare">

                                    <div class="course-preview">
                                        @if ($course->thumbnail)
                                            <img
                                                src="{{ asset($course->thumbnail) }}"
                                                alt="Thumbnail Course Saat Ini"
                                                class="current-course-image"
                                            >
                                        @else
                                            <i class="bi bi-image"></i>
                                        @endif
                                    </div>

                                    <small>Thumbnail Saat Ini</small>

                                </div>
                            </div>

                            {{-- Preview Thumbnail Baru --}}
                            <div class="col-6">
                                <div class="course-upload-area course-upload-compare">

                                    <div class="course-preview">

                                        <i class="bi bi-image" id="previewPlaceholder"></i>

                                        <img
                                            src=""
                                            alt="Preview Thumbnail Baru"
                                            id="previewImage"
                                            style="display: none;"
                                        >

                                    </div>

                                    <small>Preview Thumbnail Baru</small>

                                </div>
                            </div>

                        </div>

                        <label for="thumbnail" class="btn btn-outline-primary upload-btn">
                            <i class="bi bi-upload"></i>
                            Pilih Thumbnail Baru
                        </label>

                        <input
                            type="file"
                            name="thumbnail"
                            id="thumbnail"
                            accept=".png,.jpg,.jpeg"
                            hidden
                        >

                        @error('thumbnail')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Informasi Course --}}
                    <div class="col-md-7">

                        {{-- Judul --}}
                        <div class="mb-4">

                            <label for="title" class="form-label">
                                Judul Course
                                {{-- <span class="text-danger">*</span> --}}
                            </label>

                            <input
                                type="text"
                                name="title"
                                id="title"
                                class="form-control @error('title') is-invalid @enderror"
                                placeholder="Masukkan judul course"
                                value="{{ old('title', $course->title) }}"
                            >

                            @error('title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-4">

                            <label for="description" class="form-label">
                                Deskripsi Course
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Masukkan deskripsi course"
                            >{{ old('description', $course->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Status --}}
                        <div class="mb-4">

                            <label for="status" class="form-label">
                                Status Course
                                {{-- <span class="text-danger">*</span> --}}
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                            >
                                <option value="draft"
                                    {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="published"
                                    {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>
                                    Published
                                </option>
                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Informasi --}}
                        <div class="course-info-box">
                            <i class="bi bi-info-circle"></i>
                            <p>
                                Kosongkan pilihan thumbnail jika tidak ingin
                                mengganti gambar course.<br>
                                Format yang didukung: PNG, JPG, dan JPEG.<br>
                                Ukuran maksimal 2 MB.
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="course-form-actions">

                    <a href="{{ route('course') }}"
                        class="btn btn-cancel">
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
