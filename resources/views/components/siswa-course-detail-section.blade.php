<section class="siswa-course-detail-section">
    <div class="container">

        {{-- Tombol Kembali --}}
        <a href="{{ route('siswa.course') }}" class="back-course">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Daftar Course
        </a>

        {{-- Informasi Course --}}
        <div class="siswa-course-detail-header">

            <div class="course-detail-thumbnail">
                @if ($course->thumbnail)
                    <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}">
                @else
                    <div class="thumbnail-placeholder">
                        <i class="bi bi-book"></i>
                    </div>
                @endif
            </div>

            <div class="course-detail-info">
                <span class="course-label">
                    COURSE PEMBELAJARAN
                </span>

                <h4>{{ $course->title }}</h4>

                <p>
                    {{ $course->description ?: 'Belum ada deskripsi course.' }}
                </p>

                <div class="course-detail-meta">
                    <span>
                        <i class="bi bi-collection"></i>
                        {{ $course->levels_count }} Level Pembelajaran
                    </span>
                </div>
            </div>

        </div>

        {{-- Daftar Level --}}
        <div class="siswa-course-levels">
            <div class="course-levels-heading">
                <h5>Petualangan Belajar</h5>
                <p>Yuk, jelajahi setiap level dan tingkatkan kemampuanmu!</p>
            </div>

            {{-- Learning Path --}}
            <div class="learning-map">

                {{-- Garis Penghubung Level --}}
                <svg class="learning-map-line" aria-hidden="true">
                    <path></path>
                </svg>

                @forelse ($levels as $level)

                    <div class="learning-map-item">

                        {{-- Node Level --}}
                        <div class="learning-map-node">
                            <span>{{ $level->order }}</span>
                        </div>

                        {{-- Informasi Level --}}
                        <div class="learning-map-info">
                            <span class="level-label">
                                LEVEL {{ $level->order }}
                            </span>

                            <h6>{{ $level->title }}</h6>

                            <div class="description">
                                <p>
                                    {{ $level->description ?: 'Siap untuk memulai petualangan belajar di level ini?' }}
                                </p>
                            </div>

                            <span class="level-mission">
                                <i class="bi bi-flag-fill"></i>
                                {{ $level->missions_count }} Misi
                            </span>

                            {{-- Tombol Mulai Level --}}
                            <a href="{{ route('siswa.detail.level', [
                                'course' => $course->id,
                                'level' => $level->id
                            ]) }}" class="btn-start-level">

                                Mulai Level
                                <i class="bi bi-arrow-right"></i>

                            </a>
                        </div>

                    </div>

                @empty

                    <div class="siswa-course-empty">
                        <i class="bi bi-map"></i>
                        <h5>Petualangan Belum Dimulai!</h5>
                        <p>Belum ada level pembelajaran yang tersedia di course ini.</p>
                    </div>

                @endforelse

            </div>

        </div>

    </div>
</section>