
<section class="forgot-password-section">
    <div class="container">

        <div class="forgot-password-card">

            {{-- Back Link --}}
            <a href="{{ route('login') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>

            {{-- Header --}}
            <h2>Lupa Password?</h2>

            <p class="forgot-description">
                Masukkan alamat email yang terdaftar di SQLearn.
                Kami akan mengirimkan link untuk mengatur ulang
                password kamu.
            </p>

            {{-- Success Message --}}
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first('email') }}
                </div>
            @endif

            {{-- Forgot Password Form --}}
            <form action="{{ route('password.email') }}" method="POST">
                @csrf

                <div class="mb-3 text-start">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email terdaftar"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-forgot-password w-100">
                    Kirim Link Reset Password
                </button>
            </form>

        </div>

    </div>
</section>
