<section class="reset-password-section">
    <div class="container">
        <div class="reset-password-card">

            <h2>Atur Ulang Password</h2>

            <p class="reset-description">
                Silakan buat password baru untuk akun SQLearn kamu.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger reset-password-alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.reset.process') }}" method="POST">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="mb-3 text-start">
                    <label for="password" class="form-label">
                        Password Baru
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Masukkan password baru"
                            required
                        >

                        <button type="button" class="toggle-password" id="toggleResetPassword">
                            <i class="bi bi-eye" id="resetPasswordEyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3 text-start">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Masukkan ulang password baru"
                            required
                        >

                        <button type="button" class="toggle-password" id="toggleConfirmResetPassword">
                            <i class="bi bi-eye" id="confirmResetPasswordEyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-reset-password w-100">
                    Simpan Password Baru
                </button>
            </form>

        </div>
    </div>
</section>