<section class="change-password {{ $user->role === 'guru' ? 'change-password-guru' : 'change-password-siswa' }}">
    <div class="container-fluid">

        @if (session('password_success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('password_success') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('update.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="change-password-header">
                <h2>Ganti Password</h2>
                <p>Perbarui password akun SQLearn kamu secara berkala.</p>
            </div>

            <div class="mb-4">
                {{-- Password Saat Ini --}}
                <div class="password-wrapper">
                    <input
                        type="password"
                        class="form-control"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan password saat ini"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="toggleCurrentPassword"
                        aria-label="Show current password"
                    >
                        <i class="bi bi-eye" id="currentEyeIcon"></i>
                    </button>
                </div>
                @error('current_password')
                    <div class="text-danger error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-4">
                {{-- Password Baru --}}
                <div class="password-wrapper">
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Show new password"
                    >
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>

                @error('password')
                    <div class="text-danger error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                {{-- Konfirmasi Password Baru --}}  
                <div class="password-wrapper">
                    <input
                        type="password"
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password baru"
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

                @error('password_confirmation')
                    <div class="text-danger error-message">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tombol Ganti Password --}}
            <button type="submit" class="btn-change-password">
                Ganti Password
                {{-- <i class="bi bi-shield-lock"></i> --}}
            </button>

        </form>
    </div>
</section>
