<section class="guru-database-section">
    <main class="guru-content">
        <div class="container-fluid">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Header --}}
            <div class="guru-database-header">
                <h4>Manajemen Database</h4>
                <p>Kelola data buku dan pengunjung untuk database pembelajaran SQLearn.</p>
            </div>

            {{-- Informasi Database --}}
            <div class="database-content-header">
                <div class="database-label">
                    <h4>
                        <span>Database yang Tersedia:</span>
                        {{ $databaseTemplate?->name ?? 'Database Perpustakaan' }}
                    </h4>
                </div>

                <p>
                    {{ $databaseTemplate?->description ?? 'Belum ada deskripsi database.' }}
                </p>
            </div>

            {{-- Statistik Database --}}
            <div class="row g-3 mb-4">

                {{-- Jumlah Data Buku --}}
                <div class="col-md-6">
                    <div class="database-summary-card">
                        <div class="database-summary-icon">
                            <i class="bi bi-book"></i>
                        </div>

                        <div class="database-summary-info">
                            <h3>{{ $databaseTemplate?->tables->firstWhere('table_name', 'buku')?->rows->count() ?? 0 }}</h3>
                            <span>Jumlah Data Buku</span>
                        </div>
                    </div>
                </div>

                {{-- Jumlah Data Pengunjung --}}
                <div class="col-md-6">
                    <div class="database-summary-card">
                        <div class="database-summary-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <div class="database-summary-info">
                            <h3>{{ $databaseTemplate?->tables->firstWhere('table_name', 'pengunjung')?->rows->count() ?? 0 }}</h3>
                            <span>Jumlah Data Pengunjung</span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Tabel Buku --}}
            <div class="database-content-card">
                <div class="database-table-header">
                    <h5>Tabel Buku</h5>

                    <a href="{{ route('tambah.database.buku') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Buku
                    </a>
                </div>

                {{-- Daftar Data Buku --}}
                <div class="table-responsive">
                    <table class="table database-table align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Tahun Terbit</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($bukuRows as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $row->row_data['judul'] ?? '-' }}</td>
                                    <td>{{ $row->row_data['penulis'] ?? '-' }}</td>
                                    <td>{{ $row->row_data['kategori'] ?? '-' }}</td>
                                    <td>{{ $row->row_data['jumlah'] ?? '-' }}</td>
                                    <td>{{ $row->row_data['tahun_terbit'] ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2 database-actions">

                                            {{-- Edit --}}
                                            <a href="{{ route('edit.database.buku', $row->id) }}"
                                                class="btn btn-sm btn-edit">
                                                Edit
                                            </a>

                                            {{-- Hapus --}}
                                            <form action="{{ route('hapus.database.buku', $row->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data buku ini?')">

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
                                    <td colspan="7" class="text-center">
                                        Belum ada data buku.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tabel Pengunjung --}}
            <div class="database-content-card">
                <div class="database-table-header">
                    <h5>Tabel Pengunjung</h5>

                    <a href="{{ route('tambah.database.pengunjung') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Pengunjung
                    </a>
                </div>

                {{-- Daftar Data Pengunjung --}}
                <div class="table-responsive">
                    <table class="table database-table align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Pengunjung</th>
                                <th>Kelas</th>
                                <th>Keperluan</th>
                                <th>Tanggal Kunjungan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pengunjungRows as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $row->row_data['nama'] ?? '-' }}</td>
                                    <td>{{ $row->row_data['kelas'] ?? '-' }}</td>
                                    <td>{{ $row->row_data['keperluan'] ?? '-' }}</td>
                                    <td>{{ $row->row_data['tanggal_kunjungan'] ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2 database-actions">

                                            {{-- Edit --}}
                                            <a href="{{ route('edit.database.pengunjung', $row->id) }}"
                                                class="btn btn-sm btn-edit">
                                                Edit
                                            </a>

                                            {{-- Hapus --}}
                                            <form action="{{ route('hapus.database.pengunjung', $row->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pengunjung ini?')">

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
                                    <td colspan="6" class="text-center">
                                        Belum ada data pengunjung.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</section>