<section class="profile-completion">
    <div class="container">

        {{-- Form --}}
        <form action="{{ route('profile.store') }}" method="POST">
            @csrf
            {{-- Header --}}
            <div class="profile-header">
                {{-- <div class="profile-icon">
                    <i class="bi bi-person-circle"></i>
                </div> --}}

                <h1>Lengkapi Profilmu!</h1>
                <p>Lengkapi datamu sebelum memulai perjalanan belajar bersama SQLearn.</p>
            </div>

            {{-- Nama Pengguna --}}
            <div class="mb-4">
                <label class="form-label">Nama Pengguna</label>

                <div class="user-name">
                    {{ auth()->user()->name }}
                </div>
            </div>

            {{-- Pilihan Avatar --}}
            <div class="mb-4">
                <label class="form-label">Pilih Avatar</label>

                <div class="avatar-list">
                    @foreach ($avatars as $avatar)
                        <label>
                            <input
                                type="radio"
                                name="avatar_id"
                                value="{{ $avatar->id }}"
                                {{ old('avatar_id') == $avatar->id ? 'checked' : '' }}
                                required
                            >

                            <img
                                src="{{ asset($avatar->image_path) }}"
                                alt="{{ $avatar->name }}"
                            >

                            {{-- <span>{{ $avatar->name }}</span> --}}
                        </label>
                    @endforeach
                </div>

                @error('avatar_id')
                    <div class="text-danger mt-2">
                        {{ $message }}
                    </div>
                @enderror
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
                    value="{{ old('school_name') }}"
                    required
                >

                @error('school_name')
                    <div class="text-danger mt-2">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Tombol Simpan --}}
            <button type="submit" class="btn-submit">
                Simpan Profil
                {{-- <i class="bi bi-arrow-right"></i> --}}
            </button>

        </form>

    </div>
</section>