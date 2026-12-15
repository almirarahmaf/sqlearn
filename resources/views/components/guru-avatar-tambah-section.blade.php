<section class="guru-avatar-section">
    <div class="container-fluid">
        {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('avatar') }}"
                class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Header --}}
        <div class="avatar-header">
            <div>
                <h2>Tambah Avatar</h2>
                <p>
                    Tambahkan avatar baru yang dapat digunakan
                    siswa sebagai foto profil SQLearn.
                </p>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="avatar-form-card">

            <form action="{{ route('tambah.avatar') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

                    {{-- Upload Gambar --}}
                    <div class="col-md-5">

                        <label class="form-label">
                            Gambar Avatar
                            <span class="text-danger">*</span>
                        </label>

                        <div class="avatar-upload-area">

                            <div class="avatar-preview"
                                id="avatarPreview">

                                <i class="bi bi-image"
                                    id="previewPlaceholder"></i>

                                <img
                                    src=""
                                    alt="Preview Avatar"
                                    id="previewImage"
                                    style="display: none;"
                                >

                            </div>

                            <label for="image"
                                class="btn btn-outline-primary upload-btn">

                                <i class="bi bi-upload"></i>
                                Pilih Gambar

                            </label>

                            <input
                                type="file"
                                name="image"
                                id="image"
                                accept=".jpg,.jpeg,.png,.webp"
                                hidden
                            >

                            <small>
                                Format JPG, JPEG, PNG, atau WebP.
                                Maksimal 2 MB.
                            </small>

                            @error('image')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    {{-- Informasi Avatar --}}
                    <div class="col-md-7">

                        <div class="mb-4">

                            <label for="name" class="form-label">
                                Nama Avatar
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Masukkan nama avatar"
                                value="{{ old('name') }}"
                            >

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="avatar-info-box">
                            <i class="bi bi-info-circle"></i>
                            <p>
                                Avatar yang ditambahkan akan otomatis
                                tersedia sebagai pilihan profil siswa.
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="avatar-form-actions">

                    <a href="{{ route('avatar') }}"
                        class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        Simpan Avatar
                    </button>

                </div>

            </form>

        </div>

    </div>
</section>