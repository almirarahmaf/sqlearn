<section class="guru-level-detail-section">
    <div class="container-fluid">

        {{-- Kembali --}}
        <div class="mb-2">
            <a href="{{ route('detail.course', $course->id) }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        {{-- Header --}}
        <div class="level-detail-header">
            <div>
                <h4>Detail Level</h4>
                <p>Informasi lengkap level pembelajaran.</p>
            </div>
        </div>

        {{-- Konten Detail --}}
        <div class="level-detail-card">

            {{-- Informasi Utama --}}
            <div class="level-detail-main">
                <div>
                    <span class="level-number">
                        Level {{ $level->order }}
                    </span>

                    <h5>{{ $level->title }}</h5>

                    <p>
                        {{ $level->description ?? 'Belum ada deskripsi level.' }}
                    </p>
                </div>

                {{-- Badge --}}
                <div class="level-detail-badge">
                    @if ($level->badge)
                        <img
                            src="{{ asset($level->badge->image_path) }}"
                            alt="{{ $level->badge->name }}"
                        >

                        <span>{{ $level->badge->name }}</span>
                    @else
                        <div class="badge-placeholder">
                            <i class="bi bi-award"></i>
                        </div>

                        <span>Belum ada badge</span>
                    @endif
                </div>
            </div>

            {{-- Tujuan Pembelajaran --}}
            <div class="level-detail-objective">
                <h6>
                    <i class="bi bi-bullseye me-2"></i>
                    Tujuan Pembelajaran
                </h6>

                <p>
                    {{ $level->learning_objective ?? 'Belum ada tujuan pembelajaran.' }}
                </p>
            </div>

        </div>

        {{-- Tahapan PRIMM --}}
        <div class="level-mission-section">

            <div class="mission-header">
                <div>
                    <h5>Tahapan Pembelajaran PRIMM</h5>
                    <p>Kelola lima tahapan pembelajaran dalam level ini.</p>
                </div>
            </div>

            <div class="mission-list">

                @php
                    $primmStages = [
                        'predict' => 'Predict',
                        'run' => 'Run',
                        'investigate' => 'Investigate',
                        'modify' => 'Modify',
                        'make' => 'Make',
                    ];
                @endphp

                @foreach ($primmStages as $type => $stage)
                    @php
                        $mission = $level->missions->firstWhere('type', $type);
                    @endphp

                    <div class="mission-card">
                        <div class="mission-card-info">
                            <span class="mission-number">
                                {{ $loop->iteration }}
                            </span>

                            <div>
                                <h6>{{ $stage }}</h6>
                                <p>
                                    {{ $mission?->description ?? 'Belum ada deskripsi misi.' }}
                                </p>
                            </div>
                        </div>

                        <div class="mission-card-actions">
                            @if ($mission)
                                <a href="{{ route('detail.mission', [$course->id, $level->id, $mission->id]) }}"
                                    class="btn-mission-detail">
                                    {{-- <i class="bi bi-eye"></i> --}}
                                    Detail
                                </a>
                                <a href="{{ route('edit.mission', [$course->id, $level->id, $mission->id]) }}"
                                    class="btn-mission-edit">
                                    {{-- <i class="bi bi-pencil-square"></i> --}}
                                    Edit
                                </a>
                            @else
                                <span class="mission-status">Belum dibuat</span>
                            @endif
                        </div>
                    </div>
                @endforeach

            </div>

        </div>
    </div>
</section>