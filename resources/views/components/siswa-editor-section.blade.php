<section class="siswa-editor-section">

    <main class="siswa-content">

        <div class="container">

            {{-- Informasi Database --}}
            <div class="editor-database-info">

                <div class="editor-database-heading">
                    <div>
                        <h5>Database Perpustakaan</h5>
                    </div>
                </div>

                {{-- Daftar Tabel --}}
                <div class="editor-database-tables">

                    {{-- Tabel Buku --}}
                    <div class="editor-table-card">

                        <div class="editor-table-header">
                            <div>
                                <h6>
                                    <i class="bi bi-book"></i>
                                    Tabel Buku
                                </h6>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>id_buku</th>
                                        <th>judul</th>
                                        <th>penulis</th>
                                        <th>kategori</th>
                                        <th>jumlah</th>
                                        <th>tahun_terbit</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($buku as $item)
                                        <tr>
                                            <td>{{ $item->id_buku }}</td>
                                            <td>{{ $item->judul }}</td>
                                            <td>{{ $item->penulis }}</td>
                                            <td>{{ $item->kategori }}</td>
                                            <td>{{ $item->jumlah }}</td>
                                            <td>{{ $item->tahun_terbit }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                Belum ada data buku.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>

                    {{-- Tabel Pengunjung --}}
                    <div class="editor-table-card">

                        <div class="editor-table-header">
                            <div>
                                <h6>
                                    <i class="bi bi-people"></i>
                                    Tabel Pengunjung
                                </h6>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>id_pengunjung</th>
                                        <th>nama</th>
                                        <th>kelas</th>
                                        <th>keperluan</th>
                                        <th>tanggal_kunjungan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($pengunjung as $item)
                                        <tr>
                                            <td>{{ $item->id_pengunjung }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->kelas }}</td>
                                            <td>{{ $item->keperluan }}</td>
                                            <td>
                                                {{ $item->tanggal_kunjungan->format('Y-m-d') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                Belum ada data pengunjung.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
                
                {{-- SQL Editor Workspace --}}
                <div class="sql-editor-card">

                    <form action="{{ route('siswa.run.editor') }}" method="POST">
                        @csrf

                        {{-- Header Editor --}}
                        <div class="sql-editor-toolbar">

                            <span class="sql-editor-title">
                                SQL Editor
                            </span>

                            <div class="sql-editor-actions">

                                {{-- Reset Database --}}
                                <button
                                    type="submit"
                                    formaction="{{ route('siswa.reset.editor') }}"
                                    formmethod="POST"
                                    class="btn-reset-editor"
                                    onclick="return confirm('Yakin ingin mereset database? Semua perubahan pada sandbox akan hilang.')"
                                >
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Reset
                                </button>

                                {{-- Run Query --}}
                                <button type="submit" class="btn-run-editor">
                                    Run
                                    <i class="bi bi-play-fill"></i>
                                </button>

                            </div>

                        </div>

                        {{-- Area Query --}}
                        <div class="sql-editor-body">
                            <textarea
                                name="query"
                                class="sql-editor-input"
                                placeholder="Ketik query SQL di sini..."
                                spellcheck="false"
                            >{{ old('query') }}</textarea>
                        </div>

                    </form>

                </div>

                {{-- Query Error --}}
                @if (session('query_error'))
                    <div class="sql-query-message error">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ session('query_error') }}
                    </div>
                @endif

                {{-- Validation Error --}}
                @if ($errors->has('query'))
                    <div class="sql-query-message error">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $errors->first('query') }}
                    </div>
                @endif

                @if (session('query_success'))
                    <div class="sql-query-message success">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ session('query_success') }}
                    </div>
                @endif

                {{-- Query Result --}}
                @if (session('query_result'))
                    @php
                        $result = session('query_result');
                    @endphp

                    <div class="sql-query-result">

                        <div class="sql-result-header">
                            <div>
                                <h6>Hasil Query</h6>
                                <span>
                                    {{ count($result['rows']) }} baris ditemukan
                                </span>
                            </div>

                            <span class="sql-result-status">
                                <i class="bi bi-check-circle-fill"></i>
                                Query berhasil
                            </span>
                        </div>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        @foreach ($result['columns'] as $column)
                                            <th>{{ $column }}</th>
                                        @endforeach
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($result['rows'] as $row)
                                        <tr>
                                            @foreach ($result['columns'] as $column)
                                                <td>{{ $row[$column] ?? '-' }}</td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ count($result['columns']) }}"
                                                class="text-center">
                                                Tidak ada data yang ditemukan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                @endif

            </div>

        </div>

    </main>

</section>