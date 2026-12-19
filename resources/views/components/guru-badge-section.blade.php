<section class="guru-badge-section">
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
        <div class="badge-header">
            <div>
                <h2>Manajemen Badge</h2>
                <p>
                    Kelola badge yang akan diperoleh siswa
                    setelah menyelesaikan level pembelajaran.
                </p>
            </div>

            <a href="{{ route('tambah.badge') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
                Tambah Badge
            </a>
        </div>

        {{-- Statistik --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="badge-stat-card">
                    <div class="badge-stat-icon">
                        <i class="bi bi-award"></i>
                    </div>

                    <div>
                        <h4>{{ $badges->total() }}</h4>
                        <span>Total Badge</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar Badge --}}
        <div class="badge-content-card">

            <div class="badge-content-header">
                <div>
                    <h5>Daftar Badge</h5>
                    <p>Seluruh badge penghargaan yang tersedia di SQLearn.</p>
                </div>
            </div>

            @if ($badges->isEmpty())

                <div class="badge-empty">
                    <i class="bi bi-award"></i>
                    <h5>Belum Ada Badge</h5>
                    <p>
                        Silakan tambahkan badge baru.
                    </p>
                </div>

            @else

                <div class="row g-4">

                    @foreach ($badges as $badge)

                        <div class="col-6 col-md-4 col-lg-3 col-xl-2">

                            <div class="badge-card">

                                <div class="badge-image-wrapper">
                                    <img
                                        src="{{ asset($badge->image_path) }}"
                                        alt="{{ $badge->name }}"
                                        class="badge-image"
                                    >
                                </div>

                                <div class="badge-card-body">

                                    <h6>{{ $badge->name }}</h6>

                                    <p class="badge-description">
                                        {{ $badge->description ?: 'Belum ada deskripsi.' }}
                                    </p>

                                    <div class="badge-card-actions">

                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('edit.badge', $badge->id) }}"
                                            class="btn btn-sm btn-edit"
                                        >
                                            Edit
                                        </a>

                                        {{-- Hapus --}}
                                        <form
                                            action="{{ route('hapus.badge', $badge->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus badge ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-delete"
                                            >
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
            {{ $badges->links() }}
        </div>

    </div>
</section>
