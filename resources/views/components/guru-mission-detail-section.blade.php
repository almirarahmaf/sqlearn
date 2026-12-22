<section class="guru-mission-detail-section">
    <div class="container-fluid">

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('detail.level', [$course->id, $level->id]) }}"
                class="back-link">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        {{-- Header --}}
        <div class="mission-detail-header">
            <div>
                <h4>Detail Misi {{ ucfirst($mission->type) }}</h4>
                <p>Informasi lengkap materi dan tantangan misi.</p>
            </div>

            <a href="{{ route('edit.mission', [$course->id, $level->id, $mission->id]) }}"
                class="btn-edit-mission">
                {{-- <i class="bi bi-pencil-square"></i> --}}
                Edit Misi
            </a>
        </div>

        {{-- Informasi Misi --}}
        <div class="mission-info-card">
            <h5>Informasi Misi</h5>

            <div class="mission-info-item">
                <span>Tahapan PRIMM</span>
                <p>{{ ucfirst($mission->type) }}</p>
            </div>

            <div class="mission-info-item">
                <span>Deskripsi Misi</span>
                <p>{{ $mission->description ?? 'Belum ada deskripsi misi.' }}</p>
            </div>
        </div>

        {{-- Materi Pembelajaran --}}
        <div class="mission-content-section">
            <div class="section-heading">
                <h5>Materi Pembelajaran</h5>
                <p>Materi teks dan video yang digunakan dalam misi ini.</p>
            </div>

            @forelse ($mission->contents as $content)
                <div class="mission-content-card">
                    <h6>{{ $loop->iteration }}. {{ $content->title }}</h6>

                    <div class="mission-content-text">
                        {!! nl2br(e($content->content)) !!}
                    </div>

                    @if ($content->video_url)
                        <div class="mission-video-link">
                            <i class="bi bi-play-circle"></i>
                            <a href="{{ $content->video_url }}" target="_blank" rel="noopener noreferrer">
                                Lihat Video Pembelajaran
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="mission-content-card empty-card">
                    <p>Belum ada materi pembelajaran.</p>
                </div>
            @endforelse
        </div>

        {{-- Query SQL --}}
        <div class="mission-query-section">
            <div class="section-heading">
                <h5>Query SQL</h5>
                <p>Daftar query SQL yang digunakan dalam tahapan misi ini.</p>
            </div>

            @forelse ($mission->queries as $query)
                <div class="mission-query-card">
                    <div class="mission-query-header">
                        <h6>{{ $loop->iteration }}. {{ $query->title ?? 'Query SQL' }}</h6>

                        <span class="query-editable-badge">
                            {{ $query->is_editable ? 'Dapat Diedit Siswa' : 'Hanya Ditampilkan' }}
                        </span>
                    </div>

                    @if ($query->description)
                        <p>{{ $query->description }}</p>
                    @endif

                    <pre><code>{{ $query->query_content }}</code></pre>
                </div>
            @empty
                <div class="mission-content-card empty-card">
                    <p>Belum ada query SQL.</p>
                </div>
            @endforelse
        </div>

        {{-- Tantangan --}}
        <div class="mission-challenge-section">
            <div class="section-heading">
                <h5>Tantangan</h5>
                <p>Daftar tantangan dan pengaturan penilaian dalam misi ini.</p>
            </div>

            @forelse ($mission->challenges as $challenge)
                <div class="mission-challenge-card">
                    <div class="mission-challenge-header">
                        <h6>{{ $loop->iteration }}. {{ $challenge->title }}</h6>

                        <span class="challenge-xp-badge">
                            {{ $challenge->xp_reward }} XP
                        </span>
                    </div>

                    @if ($challenge->instruction)
                        <p class="challenge-instruction">
                            {{ $challenge->instruction }}
                        </p>
                    @endif

                    <div class="challenge-question">
                        <span>Pertanyaan</span>
                        <p>{{ $challenge->question }}</p>
                    </div>

                    <div class="challenge-type">
                        <span>Jenis Pertanyaan</span>
                        <p>
                            @switch($challenge->question_type)
                                @case('text')
                                    Isian Teks
                                    @break
                                @case('boolean')
                                    Benar / Salah
                                    @break
                                @case('single_choice')
                                    Pilihan Ganda
                                    @break
                                @case('multiple_choice')
                                    Pilihan Ganda Kompleks
                                    @break
                            @endswitch
                        </p>
                    </div>

                    @if ($challenge->options)
                        <div class="challenge-options">
                            <span>Opsi Jawaban</span>
                            <ul>
                                @foreach ($challenge->options as $option)
                                    <li>{{ $option }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($challenge->correct_answer)
                        <div class="challenge-answer">
                            <span>Jawaban Benar</span>
                            <p>{{ is_array($challenge->correct_answer) ? implode(', ', $challenge->correct_answer) : $challenge->correct_answer }}</p>
                        </div>
                    @endif

                    @if ($challenge->explanation)
                        <div class="challenge-explanation">
                            <span>Pembahasan</span>
                            <p>{{ $challenge->explanation }}</p>
                        </div>
                    @endif

                    @if ($challenge->hint_content)
                        <div class="challenge-hint">
                            <span>Petunjuk</span>
                            <p>{{ $challenge->hint_content }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="mission-challenge-card empty-card">
                    <p>Belum ada tantangan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>