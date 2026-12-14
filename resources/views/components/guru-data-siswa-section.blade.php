<section class="data-siswa-section">
    {{-- Main Content --}}
    <main class="guru-content">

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

            {{-- Page Header --}}
            <div class="mb-4">
                <h4 class="fw-bold">Data Siswa</h4>
                <p class="text-muted">
                    Kelola dan pantau seluruh akun siswa yang terdaftar di SQLearn.
                </p>
            </div>


            {{-- Search --}}
            <div class="student-search-card">
                <form action="{{ route('data.siswa') }}" method="GET">
                    <div class="row g-2">

                        <div class="col-md-9">
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Cari nama, email, atau sekolah siswa..."
                                value="{{ $search }}"
                            >
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-search flex-grow-1">
                                <i class="bi bi-search"></i>
                                Cari
                            </button>

                            <a href="{{ route('data.siswa') }}" class="btn btn-reset">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>


            {{-- Student Table --}}
            <div class="student-table-card">
                <div class="table-responsive">
                    <table class="table align-middle student-table">
                        <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Siswa</th>
                                    <th>Email</th>
                                    <th>Nama Sekolah</th>
                                    <th>Tanggal Terdaftar</th>
                                    <th>Aksi</th>

                                    <tbody>
                                    @forelse ($students as $student)
                                        <tr>
                                            <td>{{ $students->firstItem() + $loop->index }}</td>
                                            <td>{{ $student->name }}</td>
                                            <td>{{ $student->email }}</td>
                                            <td>{{ $student->profile?->school_name ?? '-' }}</td>
                                            <td>{{ $student->created_at->format('d M Y') }}</td>                                     
                                            <td>
                                                <div class="d-flex align-items-center gap-2 student-actions">
                                                    <a
                                                        href="{{ route('detail.data.siswa', $student->id) }}"
                                                        class="btn btn-sm btn-detail"
                                                    >
                                                        Detail
                                                    </a>

                                                    <a
                                                        href="{{ route('edit.data.siswa', $student->id) }}"
                                                        class="btn btn-sm btn-edit"
                                                    >
                                                        Edit
                                                    </a>

                                                    {{-- Hapus --}}
                                                    <form
                                                        action="{{ route('hapus.data.siswa', $student->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun siswa ini?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-sm btn-delete">
                                                            Hapus
                                                        </button>
                                                    </form>

                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                Belum ada siswa yang terdaftar.
                                            </td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </tr>
                            </thead>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $students->links() }}
            </div>

        </div>

    </main>
</section>