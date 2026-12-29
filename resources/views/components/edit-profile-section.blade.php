<section class="edit-profile {{ $user->role === 'guru' ? 'edit-profile-guru' : 'edit-profile-siswa' }}">
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show"
                role="alert">

                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Header --}}
            <div class="edit-profile-header">
                <h1>Edit Profil</h1>
                <p>Perbarui informasi profil akun SQLearn kamu.</p>
            </div>

            {{-- Avatar --}}
            <div class="avatar-section mb-4">

                <div class="avatar-preview">
                    <img
                        src="{{ asset($profile->avatar->image_path) }}"
                        alt="{{ $profile->avatar->name }}"
                        id="selected-avatar"
                    >
                </div>

                <button
                    type="button"
                    class="btn-change-avatar"
                    data-bs-toggle="modal"
                    data-bs-target="#avatarModal"
                >
                    {{-- <i class="bi bi-image"></i> --}}
                    Ganti Avatar
                </button>
            </div>
            <input
                type="hidden"
                name="avatar_id"
                id="avatar_id"
                value="{{ $profile->avatar_id }}"
            >

            {{-- Nama Lengkap --}}
            <div class="mb-4">
                <label for="name" class="form-label">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name', $user->name) }}"
                    required
                >

                @error('name')
                    <div class="text-danger mt-2">
                        {{ $message }}
                    </div>
                @enderror
            </div>


            {{-- Email --}}
            <div class="mb-4">
                <label for="email" class="form-label">
                    Email
                </label>

                @if ($user->role === 'guru')
                    {{-- Email Guru Bisa Diubah --}}
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        placeholder="Masukkan email"
                        value="{{ old('email', $user->email) }}"
                        required
                    >

                    @error('email')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                @else
                    {{-- Email Siswa Tidak Bisa Diubah --}}
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        value="{{ $user->email }}"
                        readonly
                    >

                    <small class="text-muted">
                        <i class="bi bi-lock"></i>
                        Email tidak dapat diubah.
                    </small>
                @endif
            </div>

            
            {{-- Nama Sekolah --}}
            <div class="mb-4">
                <label for="school_name" class="form-label">
                    Nama Sekolah
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="school_name"
                    name="school_name"
                    placeholder="Masukkan nama sekolah"
                    value="{{ old('school_name', $profile->school_name) }}"
                    required
                >

                @error('school_name')
                    <div class="text-danger mt-2">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            
        {{-- Tombol Simpan --}}
        <button type="submit" class="btn-save-profile">
            Simpan Perubahan
            {{-- <i class="bi bi-check2-circle"></i> --}}
        </button>

        </form>


        {{-- Modal Pilihan Avatar --}}
        <div class="modal fade" id="avatarModal" tabindex="-1"
            aria-labelledby="avatarModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="avatarModalLabel">
                            Pilih Avatar
                        </h5>

                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="avatar-list">

                            @foreach ($avatars as $avatar)
                                <label class="avatar-option">

                                    <input
                                        type="radio"
                                        name="selected_avatar"
                                        value="{{ $avatar->id }}"
                                        data-image="{{ asset($avatar->image_path) }}"
                                        data-name="{{ $avatar->name }}"
                                        {{ $profile->avatar_id == $avatar->id ? 'checked' : '' }}
                                    >

                                    <img
                                        src="{{ asset($avatar->image_path) }}"
                                        alt="{{ $avatar->name }}"
                                    >

                                    {{-- <span>{{ $avatar->name }}</span> --}}

                                </label>
                            @endforeach

                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-modal-cancel"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="button" class="btn-modal-select"
                            id="confirm-avatar">
                            Pilih Avatar
                        </button>
                    </div>

                </div>
            </div>
        </div>


    </div>
</section>
