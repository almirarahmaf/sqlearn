<section class="guru-database-pengunjung-create-section">
    <div class="container-fluid">

        {{-- Back Link --}}
        <a href="{{ route('database') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        {{-- Header --}}
        <div class="database-form-header">
            <h4>Tambah Data Pengunjung</h4>
            <p>Lengkapi informasi pengunjung untuk database pembelajaran SQLearn.</p>
        </div>

        {{-- Form --}}
        <div class="database-form-card">
            <form action="{{ route('simpan.database.pengunjung') }}" method="POST">
                @csrf

                {{-- Nama Pengunjung --}}
                <div class="mb-4">
                    <label for="nama" class="form-label">
                        Nama Pengunjung <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama" id="nama"
                        class="form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama pengunjung"
                        required>

                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kelas --}}
                <div class="mb-4">
                    <label for="kelas" class="form-label">
                        Kelas <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="kelas" id="kelas"
                        class="form-control @error('kelas') is-invalid @enderror"
                        value="{{ old('kelas') }}"
                        placeholder="Contoh: XI TKJ 1"
                        required>

                    @error('kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Keperluan --}}
                <div class="mb-4">
                    <label for="keperluan" class="form-label">
                        Keperluan <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="keperluan" id="keperluan"
                        class="form-control @error('keperluan') is-invalid @enderror"
                        value="{{ old('keperluan') }}"
                        placeholder="Masukkan keperluan kunjungan"
                        required>

                    @error('keperluan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Kunjungan --}}
                <div class="mb-4">
                    <label for="tanggal_kunjungan" class="form-label">
                        Tanggal Kunjungan <span class="text-danger">*</span>
                    </label>

                    <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
                        class="form-control @error('tanggal_kunjungan') is-invalid @enderror"
                        value="{{ old('tanggal_kunjungan') }}"
                        required>

                    @error('tanggal_kunjungan')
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