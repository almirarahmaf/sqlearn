<section class="guru-evaluasi-section">
    <div class="container-fluid">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
        @endif

        {{-- Header --}}
        <div class="evaluasi-header">
            <div>
                <h4>Manajemen Evaluasi</h4>
                <p>Kelola evaluasi pembelajaran untuk setiap course SQLearn.</p>
            </div>

            <a href="{{ route('tambah.evaluasi') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Tambah Evaluasi
            </a>
        </div>

        {{-- Daftar Evaluasi --}}
        <div class="evaluasi-list">

            @forelse ($evaluations as $evaluation)
                <div class="evaluasi-card">

                    {{-- Card Body --}}
                    <div class="evaluasi-card-body">

                        <div class="evaluasi-card-heading">
                            <h5>{{ $evaluation->title }}</h5>

                            <span class="evaluasi-status {{ $evaluation->is_published ? 'status-published' : 'status-draft' }}">
                                {{ $evaluation->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>

                        <p class="evaluasi-description">
                            {{ $evaluation->description ?? 'Belum ada deskripsi evaluasi.' }}
                        </p>

                        {{-- Informasi Evaluasi --}}
                        <div class="evaluasi-meta">
                            <span>
                                <i class="bi bi-book"></i>
                                {{ $evaluation->course->title }}
                            </span>

                            <span>
                                <i class="bi bi-patch-question"></i>
                                {{ $evaluation->questions_count ?? $evaluation->questions->count() }} Soal
                            </span>

                            <span>
                                <i class="bi bi-calendar3"></i>
                                {{ $evaluation->created_at->format('d M Y') }}
                            </span>
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="evaluasi-card-actions">
                        <a href="{{ route('detail.evaluasi', $evaluation->id) }}"
                            class="btn btn-detail">
                            {{-- <i class="bi bi-plus-circle"></i> --}}
                            Detail
                        </a>

                        <a href="{{ route('edit.evaluasi', $evaluation->id) }}" class="btn btn-edit">
                            Edit
                        </a>

                        <form action="{{ route('hapus.evaluasi', $evaluation->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus evaluasi ini? Semua soal dan data terkait juga akan dihapus.')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-delete">
                                {{-- <i class="bi bi-trash"></i> --}}
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="evaluasi-empty">
                    <i class="bi bi-clipboard-x"></i>
                    <h5>Belum Ada Evaluasi</h5>
                    <p>Silakan tambahkan evaluasi pertama untuk course pembelajaran kamu.</p>
                </div>
            @endforelse

        </div>

    </div>
</section>