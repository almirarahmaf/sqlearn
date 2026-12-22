<section class="guru-avatar-section">
    <div class="container-fluid">

        {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('avatar') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Header --}}
        <div class="avatar-header">
            <div>
                <h2>Edit Avatar</h2>
                <p>
                    Perbarui informasi dan gambar avatar
                    yang tersedia sebagai pilihan profil siswa.
                </p>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="avatar-form-card">

            <form action="{{ route('update.avatar', $avatar->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- Preview Gambar --}}
                    <div class="col-md-5">

                        <label class="form-label">
                            Gambar Avatar
                        </label>

                        <div class="row g-3">

                            {{-- Gambar Saat Ini --}}
                            <div class="col-6">
                                <div class="avatar-upload-area">
                                    <div class="avatar-preview">
                                        <img
                                            src="{{ asset($avatar->image_path) }}"
                                            alt="Gambar Avatar Saat Ini"
                                            class="current-avatar-image"
                                        >
                                    </div>

                                    <small class="d-block mt-2">
                                        Gambar Saat Ini
                                    </small>
                                </div>
                            </div>

                            {{-- Preview Gambar Baru --}}
                            <div class="col-6">
                                <div class="avatar-upload-area">
                                    <div class="avatar-preview">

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
                            accept=".jpg,.jpeg,.png,.webp"
                            hidden
                        >

                        {{-- <div class="avatar-upload-info">
                            <i class="bi bi-info-circle"></i>

                            <p>
                                Kosongkan jika tidak ingin mengganti gambar.
                                Format yang didukung: JPG, JPEG, PNG, atau WebP.
                                Ukuran maksimal 2 MB.
                            </p>

                        </div> --}}

                        @error('image')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Informasi Avatar --}}
                    <div class="col-md-7">

                        <div class="mb-4">

                            <label for="name" class="form-label">
                                Nama Avatar
                                {{-- <span class="text-danger">*</span> --}}
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Masukkan nama avatar"
                                value="{{ old('name', $avatar->name) }}"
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
                                Kosongkan jika tidak ingin mengganti gambar.<br>
                                Format yang didukung: JPG, JPEG, PNG, atau WebP.<br>
                                Ukuran maksimal 2 MB.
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
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>
</section>