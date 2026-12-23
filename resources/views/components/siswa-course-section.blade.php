<section class="siswa-course-section">
    <div class="container">

        {{-- Header --}}
        <div class="siswa-course-header">

            <div class="siswa-course-heading">
                <span class="course-eyebrow">
                    COURSE PEMBELAJARAN
                </span>

                <h4>
                    Yuk, Mulai Petualangan Belajarmu!
                </h4>

                <p>
                    Pilih course pembelajaranmu, pelajari hal baru, dan kumpulkan
                    pencapaian bersama SQLearn.
                </p>
            </div>

            {{-- Search Course --}}
            <form action="{{ route('siswa.course') }}" method="GET" class="siswa-course-search">
                <div class="search-input-wrapper">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Mau belajar apa hari ini?"
                    >

                    @if ($search)
                        <a href="{{ route('siswa.course') }}" class="search-reset" title="Hapus pencarian">
                            <i class="bi bi-x-circle-fill"></i>
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">
                    Cari
                </button>
            </form>

        </div>

        {{-- Daftar Course --}}
        <div class="siswa-course-list">

            @forelse ($courses as $course)

                <div class="siswa-course-card">

                    {{-- Thumbnail --}}
                    <div class="siswa-course-thumbnail">
                        @if ($course->thumbnail)
                            <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}">
                        @else
                            <div class="thumbnail-placeholder">
                                <i class="bi bi-book"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Informasi Course --}}
                    <div class="siswa-course-content">
                        <h5>{{ $course->title }}</h5>

                        <p>
                            {{ $course->description ?: 'Belum ada deskripsi course.' }}
                        </p>

                        <div class="siswa-course-meta">
                            <span>
                                <i class="bi bi-collection"></i>
                                {{ $course->levels_count }} Level
                            </span>
                        </div>

                        <a href="{{ route('siswa.detail.course', $course->id) }}" class="btn btn-primary">
                            Lihat Course
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>

                </div>

            @empty

                <div class="siswa-course-empty">
                    <i class="bi bi-journal-x"></i>
                    <h5>Belum Ada Course</h5>
                    <p>Belum ada course pembelajaran yang tersedia saat ini.</p>
                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="siswa-course-pagination">
            {{ $courses->links() }}
        </div>

    </div>
</section>