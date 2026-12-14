<section class="edit-data-siswa-section">
    <main class="guru-content">
        <div class="container-fluid">

            {{-- Page Header --}}
            <div class="mb-4">
                <a href="{{ route('data.siswa') }}" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>

                <h4 class="fw-bold mt-2" style="align-items: center">Edit Data Siswa</h4>
                <p class="text-muted">
                    Perbarui informasi akun siswa SQLearn.
                </p>
            </div>

            {{-- Form Edit --}}
            <div class="student-edit-card">
                <form action="{{ route('update.data.siswa', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama Lengkap --}}
                    <div class="mb-4">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $student->name) }}"
                            placeholder="Masukkan nama lengkap siswa"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $student->email) }}"
                            placeholder="Masukkan email siswa"
                            required
                        >

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama Sekolah --}}
                    <div class="mb-4">
                        <label for="school_name" class="form-label">Nama Sekolah</label>
                        <input
                            type="text"
                            name="school_name"
                            id="school_name"
                            class="form-control @error('school_name') is-invalid @enderror"
                            value="{{ old('school_name', $student->profile?->school_name) }}"
                            placeholder="Masukkan nama sekolah"
                            required
                        >

                        @error('school_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-4">
                        <label for="password" class="form-label">Password Baru</label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Kosongkan jika tidak ingin mengubah password"
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="toggleStudentPassword"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye" id="studentPasswordEyeIcon"></i>
                            </button>
                        </div>

                        @error('password')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                        <small class="text-muted">
                            Password minimal 8 karakter.
                        </small>
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            Konfirmasi Password Baru
                        </label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                placeholder="Masukkan ulang password baru"
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="toggleStudentConfirmPassword"
                                aria-label="Show confirmation password"
                            >
                                <i class="bi bi-eye" id="studentConfirmEyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Form Actions --}}
                    <div class="student-edit-actions">
                        <a href="{{ route('data.siswa') }}" class="btn btn-cancel">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-save">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</section>