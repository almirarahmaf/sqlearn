<section class="guru-avatar-section">
    <div class="container-fluid">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>
        @endif

        {{-- Header --}}
        <div class="avatar-header">
            <div>
                <h2>Manajemen Avatar</h2>
                <p>
                    Kelola avatar yang dapat digunakan siswa
                    sebagai foto profil SQLearn.
                </p>
            </div>

            <a href="{{ route('tambah.avatar') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
                Tambah Avatar
            </a>
        </div>

        {{-- Statistik --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="avatar-stat-card">
                    <div class="avatar-stat-icon">
                        <i class="bi bi-images"></i>
                    </div>
                    <div>
                        <h4>{{ $avatars->total() }}</h4>
                        <span>Total Avatar</span>
                    </div>
                </div>
            </div>

            {{-- <div class="col-md-4">
                <div class="avatar-stat-card">
                    <div class="avatar-stat-icon active">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <h4>{{ \App\Models\Avatar::where('is_active', true)->count() }}</h4>
                        <span>Avatar Aktif</span>
                    </div>
                </div>
            </div> --}}

            {{-- <div class="col-md-4">
                <div class="avatar-stat-card">
                    <div class="avatar-stat-icon inactive">
                        <i class="bi bi-pause-circle"></i>
                    </div>
                    <div>
                        <h4>{{ \App\Models\Avatar::where('is_active', false)->count() }}</h4>
                        <span>Avatar Nonaktif</span>
                    </div>
                </div>
            </div> --}}

        </div>

        {{-- Daftar Avatar --}}
        <div class="avatar-content-card">

            <div class="avatar-content-header">
                <div>
                    <h5>Daftar Avatar</h5>
                    <p>Seluruh avatar yang tersedia di SQLearn.</p>
                </div>
            </div>

            @if ($avatars->isEmpty())

                <div class="avatar-empty">
                    <i class="bi bi-images"></i>
                    <h5>Belum Ada Avatar</h5>
                    <p>
                        Belum ada avatar yang ditambahkan.
                        Silakan tambahkan avatar baru.
                    </p>
                </div>

            @else

                <div class="row g-4">

                    @foreach ($avatars as $avatar)

                        <div class="col-6 col-md-4 col-lg-3 col-xl-2">

                            <div class="avatar-card">

                                <div class="avatar-image-wrapper">
                                    <img
                                        src="{{ asset($avatar->image_path) }}"
                                        alt="{{ $avatar->name }}"
                                        class="avatar-image"
                                    >
                                </div>

                                <div class="avatar-card-body">

                                    <h6>{{ $avatar->name }}</h6>

                                    {{-- @if ($avatar->is_active)
                                        <span class="avatar-status active">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="avatar-status inactive">
                                            Nonaktif
                                        </span>
                                    @endif --}}

                                    {{-- <form
                                        action="{{ route('status.avatar', $avatar->id) }}"
                                        method="POST"
                                        class="avatar-status-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-status {{ $avatar->is_active ? 'btn-deactivate' : 'btn-activate' }}"
                                        >
                                            {{ $avatar->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form> --}}

                                    <div class="avatar-card-actions">

                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('edit.avatar', $avatar->id) }}"
                                            class="btn btn-sm btn-edit"
                                        >
                                            Edit
                                        </a>

                                        {{-- Hapus --}}
                                        <form
                                            action="{{ route('hapus.avatar', $avatar->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus avatar ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $avatars->links() }}
        </div>
    </div>
</section>