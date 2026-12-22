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
                <h4>Tambah Course</h4>
                <p>
                    Tambahkan course baru sebagai wadah pembelajaran
                    bagi siswa SQLearn.
                </p>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="course-form-card">

            <form action="{{ route('course.proses') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

                    {{-- Upload Thumbnail --}}
                    <div class="col-md-5">

                        <label class="form-label">
                            Thumbnail Course
                        </label>

                        <div class="course-upload-area course-upload-single">

                            <div class="course-preview" id="coursePreview">

                                <i class="bi bi-image" id="previewPlaceholder"></i>

                                <img
                                    src=""
                                    alt="Preview Thumbnail"
                                    id="previewImage"
                                    style="display: none;"
                                >

                            </div>

                            <label for="thumbnail"
                                class="btn btn-outline-primary upload-btn">

                                <i class="bi bi-upload"></i>
                                Pilih Gambar

                            </label>

                            <input
                                type="file"
                                name="thumbnail"
                                id="thumbnail"
                                accept=".png,.jpg,.jpeg"
                                hidden
                            >

                            <small>
                                Format PNG, JPG, atau JPEG. Maksimal 2 MB.
                            </small>

                            @error('thumbnail')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    {{-- Informasi Course --}}
                    <div class="col-md-7">

                        {{-- Judul --}}
                        <div class="mb-4">

                            <label for="title" class="form-label">
                                Judul Course
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="title"
                                id="title"
                                class="form-control @error('title') is-invalid @enderror"
                                placeholder="Masukkan judul course"
                                value="{{ old('title') }}"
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
                                class="form-control @error('description') is-invalid @enderror"
                                rows="4"
                                placeholder="Masukkan deskripsi course"
                            >{{ old('description') }}</textarea>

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
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                            >
                                <option value="draft"
                                    {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="published"
                                    {{ old('status') == 'published' ? 'selected' : '' }}>
                                    Published
                                </option>
                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Info --}}
                        <div class="course-info-box">
                            <i class="bi bi-info-circle"></i>
                            <p>
                                Course merupakan wadah pembelajaran
                                yang dapat berisi beberapa level.
                                Setiap level memiliki tahapan PRIMM
                                untuk membantu siswa mempelajari SQL.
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
                        Simpan Course
                    </button>

                </div>

            </form>

        </div>

    </div>
</section>