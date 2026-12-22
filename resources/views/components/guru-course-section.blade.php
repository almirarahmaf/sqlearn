<section class="guru-course-section">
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
        <div class="course-header">
            <div>
                <h4>Manajemen Course</h4>
                <p>Kelola course pembelajaran SQLearn.</p>
            </div>

            <a href="{{ route('tambah.course') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Tambah Course
            </a>
        </div>

        {{-- Daftar Course --}}
        <div class="course-list">

            @forelse ($courses as $course)
                <div class="course-card">

                    {{-- Thumbnail --}}
                    <div class="course-thumbnail">
                        @if ($course->thumbnail)
                            <img
                                src="{{ asset($course->thumbnail) }}"
                                alt="{{ $course->title }}"
                            >
                        @else
                            <i class="bi bi-image"></i>
                        @endif
                    </div>

                    {{-- Card Body --}}
                    <div class="course-card-body">

                        <h5>{{ $course->title }}</h5>

                        <p class="course-description">
                            {{ $course->description ?? 'Belum ada deskripsi course.' }}
                        </p>

                        {{-- Status --}}
                        <span class="course-status status-{{ $course->status }}">
                            {{ $course->status === 'published' ? 'Published' : 'Draft' }}
                        </span>

                        {{-- Informasi Course --}}
                        <div class="course-meta">
                            <span>
                                <i class="bi bi-layers"></i>
                                {{ $course->levels_count ?? 0 }} Level
                            </span>

                            <span>
                                <i class="bi bi-calendar3"></i>
                                {{ $course->created_at->format('d M Y') }}
                            </span>
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="course-card-actions">
                        <a href="{{ route('detail.course', $course->id) }}"
                            class="btn btn-detail">
                            Detail
                        </a>

                        <a href="{{ route('edit.course', $course->id) }}"
                            class="btn btn-edit">
                            Edit
                        </a>

                        <form action="{{ route('hapus.course', $course->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus course ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-delete">
                                Hapus
                            </button>

                        </form>
                    </div>

                </div>
            @empty
                <div class="course-empty">
                    <i class="bi bi-journal-x"></i>
                    <h5>Belum Ada Pembelajaran</h5>
                    <p>Silakan tambahkan course pembelajaran pertama kamu.</p>
                </div>
            @endforelse

        </div>

    </div>
</section>