
<section class="guru-evaluasi-section">
    <div class="container-fluid">
         {{-- Notifikasi Berhasil --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
        @endif

        {{-- Notifikasi Gagal --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('evaluasi') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Header --}}
        <div class="evaluasi-header">
            <div>
                <h4>Detail Evaluasi</h4>
                <p>Informasi lengkap evaluasi dan soal pembelajaran.</p>
            </div>

            <div class="evaluasi-header-actions">
                {{-- Tombol Publikasi --}}
                <form action="{{ route('toggle.publish.evaluasi', $evaluation->id) }}"
                    method="POST"
                    onsubmit="return confirm('{{ $evaluation->is_published ? 'Apakah kamu yakin ingin membatalkan publikasi evaluasi ini?' : 'Apakah kamu yakin ingin mempublikasikan evaluasi ini?' }}')">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="btn {{ $evaluation->is_published ? 'btn-unpublish' : 'btn-publish' }}">

                        <i class="bi {{ $evaluation->is_published ? 'bi-eye-slash' : 'bi-send' }} me-2"></i>

                        {{ $evaluation->is_published ? 'Batalkan Publikasi' : 'Publikasikan' }}
                    </button>
                </form>

                {{-- Tombol Tambah Soal --}}
                <a href="{{ route('tambah.soal.evaluasi', $evaluation->id) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tambah Soal
                </a>
            </div>
        </div>

        {{-- Informasi Evaluasi --}}
        <div class="evaluasi-detail-card">

            <div class="evaluasi-detail-heading">
                <h5>{{ $evaluation->title }}</h5>

                <span class="evaluasi-status
                    {{ $evaluation->is_published ? 'status-published' : 'status-draft' }}">
                    {{ $evaluation->is_published ? 'Published' : 'Draft' }}
                </span>
            </div>

            <div class="evaluasi-detail-description">
                <label>Deskripsi Evaluasi</label>
                <p>
                    {{ $evaluation->description ?: 'Belum ada deskripsi evaluasi.' }}
                </p>
            </div>

            <div class="evaluasi-detail-meta">

                <div>
                    <i class="bi bi-book"></i>
                    <span>{{ $evaluation->course->title }}</span>
                </div>

                <div>
                    <i class="bi bi-list-check"></i>
                    <span>{{ $evaluation->questions->count() }} Soal</span>
                </div>

                <div>
                    <i class="bi bi-calendar3"></i>
                    <span>
                        Dibuat {{ $evaluation->created_at->format('d M Y') }}
                    </span>
                </div>

            </div>

        </div>

        {{-- Daftar Soal --}}
        <div class="evaluasi-question-section">

            <div class="evaluasi-question-header">
                <div>
                    <h5>Daftar Soal</h5>
                    <p>Kelola pertanyaan dan pilihan jawaban evaluasi.</p>
                </div>

                <span>{{ $evaluation->questions->count() }} Soal</span>
            </div>

            @forelse ($evaluation->questions as $index => $question)

                <div class="evaluasi-question-card">

                    <div class="evaluasi-question-title">
                        <span>Soal {{ $index + 1 }}</span>

                        <div class="evaluasi-question-actions">
                            <a href="{{ route('edit.soal.evaluasi', [$evaluation->id, $question->id]) }}"
                                class="btn btn-edit">
                                {{-- <i class="bi bi-pencil-square"></i> --}}
                                Edit
                            </a>

                            <form action="{{ route('hapus.soal.evaluasi', [$evaluation->id, $question->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus soal ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-delete">
                                    {{-- <i class="bi bi-trash"></i> --}}
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="evaluasi-question-text">
                        {{ $question->question }}
                    </p>

                    <div class="evaluasi-options">

                        @foreach (['a', 'b', 'c', 'd', 'e'] as $option)

                            <div class="evaluasi-option
                                {{ $question->correct_answer === strtoupper($option)
                                    ? 'option-correct'
                                    : '' }}">

                                <span class="option-label">
                                    {{ strtoupper($option) }}
                                </span>

                                <span class="option-text">
                                    {{ $question->{'option_' . $option} }}
                                </span>

                                @if ($question->correct_answer === strtoupper($option))
                                    <span class="correct-label">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Kunci Jawaban
                                    </span>
                                @endif

                            </div>

                        @endforeach

                    </div>

                </div>

            @empty

                <div class="evaluasi-question-empty">
                    <i class="bi bi-clipboard-x"></i>
                    <h5>Belum Ada Soal</h5>
                    <p>Tambahkan soal untuk melengkapi evaluasi ini.</p>
                </div>

            @endforelse

        </div>

    </div>
</section>
