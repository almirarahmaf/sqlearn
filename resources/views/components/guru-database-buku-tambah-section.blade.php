<section class="guru-database-buku-create-section">
    <div class="container-fluid">

        {{-- Back Link --}}
        <a href="{{ route('database') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        {{-- Header --}}
        <div class="database-form-header">
            <h4>Tambah Data Buku</h4>
            <p>Lengkapi informasi buku untuk database pembelajaran SQLearn.</p>
        </div>

        {{-- Form --}}
        <div class="database-form-card">

            <form action="{{ route('simpan.database.buku') }}" method="POST">
                @csrf

                {{-- Judul Buku --}}
                <div class="mb-4">
                    <label for="judul" class="form-label">
                        Judul Buku <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="judul" id="judul"
                        class="form-control @error('judul') is-invalid @enderror"
                        value="{{ old('judul') }}"
                        placeholder="Masukkan judul buku"
                        required>

                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Penulis --}}
                <div class="mb-4">
                    <label for="penulis" class="form-label">
                        Penulis <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="penulis" id="penulis"
                        class="form-control @error('penulis') is-invalid @enderror"
                        value="{{ old('penulis') }}"
                        placeholder="Masukkan nama penulis"
                        required>

                    @error('penulis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="mb-4">
                    <label for="kategori" class="form-label">
                        Kategori <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="kategori" id="kategori"
                        class="form-control @error('kategori') is-invalid @enderror"
                        value="{{ old('kategori') }}"
                        placeholder="Masukkan kategori buku"
                        required>

                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jumlah --}}
                <div class="mb-4">
                    <label for="jumlah" class="form-label">
                        Jumlah Buku <span class="text-danger">*</span>
                    </label>

                    <input type="number" name="jumlah" id="jumlah"
                        class="form-control @error('jumlah') is-invalid @enderror"
                        value="{{ old('jumlah') }}"
                        placeholder="Masukkan jumlah buku"
                        min="0"
                        required>

                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tahun Terbit --}}
                <div class="mb-4">
                    <label for="tahun_terbit" class="form-label">
                        Tahun Terbit <span class="text-danger">*</span>
                    </label>

                    <input type="number" name="tahun_terbit" id="tahun_terbit"
                        class="form-control @error('tahun_terbit') is-invalid @enderror"
                        value="{{ old('tahun_terbit') }}"
                        placeholder="Contoh: 2024"
                        min="1901"
                        max="2155"
                        required>

                    @error('tahun_terbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Form Actions --}}
                <div class="database-form-actions">

                    <a href="{{ route('database') }}" class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        Simpan Data
                    </button>

                </div>

            </form>

        </div>
    </div>
</section>