<section class="guru-course-section">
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

        {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('course') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Header --}}
        <div class="course-header">
            <div>
                <h4>Detail Course</h4>
                <p>Informasi lengkap course pembelajaran SQLearn.</p>
            </div>
        </div>

        {{-- Informasi Course --}}
        <div class="course-detail-card">

            <div class="row g-4">

                {{-- Thumbnail --}}
                <div class="col-md-4">
                    <div class="course-detail-thumbnail">
                        @if ($course->thumbnail)
                            <img
                                src="{{ asset($course->thumbnail) }}"
                                alt="{{ $course->title }}"
                            >
                        @else
                            <i class="bi bi-image"></i>
                        @endif
                    </div>
                </div>

                {{-- Informasi --}}
                <div class="col-md-8">

                    <div class="course-detail-heading">
                        <h5>{{ $course->title }}</h5>

                        <span class="course-status status-{{ $course->status }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </div>

                    <div class="course-detail-description">
                        <label>Deskripsi Course</label>

                        <p>
                            {{ $course->description ?: 'Belum ada deskripsi course.' }}
                        </p>
                    </div>

                    <div class="course-detail-meta">

                        <div>
                            <i class="bi bi-layers"></i>
                            <span>{{ $course->levels_count }} Level</span>
                        </div>

                        <div>
                            <i class="bi bi-calendar3"></i>
                            <span>
                                Dibuat {{ $course->created_at->format('d M Y') }}
                            </span>
                        </div>

                    </div>

                    <div class="course-detail-actions">
                        <a href="{{ route('edit.course', $course->id) }}"
                            class="btn btn-edit">
                            {{-- <i class="bi bi-pencil-square me-1"></i> --}}
                            Edit Course
                        </a>
                    </div>

                </div>

            </div>

        </div>

        {{-- Daftar Level Content --}}
        @include('components.guru-level-section')
    </div>
</section>