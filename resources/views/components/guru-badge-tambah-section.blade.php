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
                <h2>Tambah Badge</h2>
                <p>
                    Tambahkan badge baru sebagai penghargaan
                    bagi siswa yang berhasil menyelesaikan level pembelajaran.
                </p>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="badge-form-card">

            <form action="{{ route('badge.proses') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

                    {{-- Upload Gambar --}}
                    <div class="col-md-5">

                        <label class="form-label">
                            Gambar Badge
                            <span class="text-danger">*</span>
                        </label>

                        <div class="badge-upload-area">

                            <div class="badge-preview" id="badgePreview">

                                <i class="bi bi-image"
                                    id="previewPlaceholder"></i>

                                <img
                                    src=""
                                    alt="Preview Badge"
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
                                accept=".png"
                                hidden
                            >

                            <small>
                                Format PNG. Maksimal 2 MB.
                            </small>

                            @error('image')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    {{-- Informasi Badge --}}
                    <div class="col-md-7">

                        <div class="mb-4">

                            <label for="name" class="form-label">
                                Nama Badge
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Masukkan nama badge"
                                value="{{ old('name') }}"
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
                                class="form-control @error('description') is-invalid @enderror"
                                rows="4"
                                placeholder="Masukkan deskripsi badge"
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="badge-info-box">
                            <i class="bi bi-info-circle"></i>
                            <p>
                                Badge akan menjadi penghargaan yang
                                diperoleh siswa setelah menyelesaikan
                                level pembelajaran tertentu.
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
                        Simpan Badge
                    </button>

                </div>

            </form>

        </div>

    </div>
</section>
