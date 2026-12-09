<section class="login-section">
    <div class="container">

        <div class="login-card">

            {{-- Back Link --}}
            <a href="{{ route('login') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>

            {{-- Header --}}
            <div class="login-header">
                <h2>Buat Akun SQLearn!</h2>
                <p>
                    Daftar sekarang dan mulai perjalanan
                    belajar SQL bersama SQLearn.
                </p>
            </div>

            {{-- Register Form --}}
            <form action="" method="POST">
                {{-- @csrf --}}

                {{-- Error Message --}}
                @if($errors->any())
                    <div class="alert alert-danger login-alert">
                        @foreach($errors->all() as $item)
                            <div>{{ $item }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- Nama Lengkap --}}
                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        placeholder="Masukkan nama lengkap Anda"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Buat password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Show password"
                        >
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Masukkan kembali password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="toggleConfirmPassword"
                            aria-label="Show confirmation password"
                        >
                            <i class="bi bi-eye" id="confirmEyeIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- Role --}}
                <div class="mb-4">
                    <label for="role" class="form-label">
                        Daftar Sebagai
                    </label>

                    <select
                        class="form-select"
                        id="role"
                        name="role"
                        required
                    >
                        <option value="" selected disabled>
                            Pilih jenis akun
                        </option>

                        <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>
                            Siswa
                        </option>

                        <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>
                            Guru
                        </option>
                    </select>
                </div>

                {{-- Register Button --}}
                <button type="submit" class="btn btn-login w-100">
                    Register
                </button>

            </form>

            {{-- Login Link --}}
            <div class="register-link">
                <p>
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Login</a>
                </p>
            </div>

        </div>

    </div>
</section>
