<section class="guru-badge-section">
    <div class="container-fluid">

        {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('badge') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Header --}}
        <div class="badge-header">
            <div>
                <h2>Edit Badge</h2>
                <p>
                    Perbarui informasi dan gambar badge
                    yang digunakan sebagai penghargaan bagi siswa.
                </p>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="badge-form-card">

            <form action="{{ route('update.badge', $badge->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- Preview Gambar --}}
                    <div class="col-md-5">

                        <label class="form-label">
                            Gambar Badge
                        </label>

                        <div class="row g-3">

                            {{-- Gambar Saat Ini --}}
                            <div class="col-6">
                                <div class="badge-upload-area">
                                    <div class="badge-preview">
                                        <img
                                            src="{{ asset($badge->image_path) }}"
                                            alt="Gambar Badge Saat Ini"
                                            class="current-badge-image"
                                        >
                                    </div>

                                    <small class="d-block mt-2">
                                        Gambar Saat Ini
                                    </small>
                                </div>
                            </div>

                            {{-- Preview Gambar Baru --}}
                            <div class="col-6">
                                <div class="badge-upload-area">
                                    <div class="badge-preview">

                                        <i class="bi bi-image"
                                            id="previewPlaceholder"></i>

                                        <img
                                            src=""
                                            alt="Preview Gambar Baru"
                                            id="previewImage"
                                            style="display: none;"
                                        >

                                    </div>

                                    <small class="d-block mt-2">
                                        Preview Gambar Baru
                                    </small>
                                </div>
                            </div>

                        </div>

                        <label for="image"
                            class="btn btn-outline-primary upload-btn mt-3">

                            <i class="bi bi-upload"></i>
                            Pilih Gambar Baru

                        </label>

                        <input
                            type="file"
                            name="image"
                            id="image"
                            accept=".png"
                            hidden
                        >

                        @error('image')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Informasi Badge --}}
                    <div class="col-md-7">

                        <div class="mb-4">

                            <label for="name" class="form-label">
                                Nama Badge
                                {{-- <span class="text-danger">*</span> --}}
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Masukkan nama badge"
                                value="{{ old('name', $badge->name) }}"
                            >

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-4">

                            <label for="description" class="form-label">
                                Deskripsi Badge
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Masukkan deskripsi badge"
                            >{{ old('description', $badge->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="badge-info-box">
                            <i class="bi bi-info-circle"></i>
                            <p>
                                Kosongkan pilihan gambar jika tidak ingin
                                mengganti gambar badge.<br>
                                Format yang didukung: PNG.<br>
                                Ukuran maksimal 2 MB.
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="badge-form-actions">

                    <a href="{{ route('badge') }}"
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
