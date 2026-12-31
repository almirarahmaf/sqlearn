<section class="siswa-learning-section">
    {{-- Topbar --}}
    <header class="learning-topbar">

        {{-- Logo dan tombol toggle --}}
        <div class="learning-logo-area">
            <div class="learning-logo">
                SQLearn<span>.</span>
            </div>

            <button type="button"
                class="learning-sidebar-toggle"
                id="learningSidebarToggle"
                aria-label="Buka navigasi"
                aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
        </div>

        {{-- Progress Pembelajaran --}}
        <div class="learning-progress">
            <div class="learning-progress-bar">
                <div class="learning-progress-fill"></div>
            </div>

            <span>
                0/{{ $missions->sum('challenges_count') }}
                tantangan selesai
            </span>
        </div>

        {{-- Informasi Siswa --}}
        <div class="learning-user-info">

            <span class="learning-level-badge">
                <i class="bi bi-star-fill"></i>
                Level {{ $level->order }}
            </span>

            <span class="learning-xp-badge">
                <i class="bi bi-lightning-charge-fill"></i>
                0 XP
            </span>

            <div class="learning-avatar">
                <img
                    src="{{ auth()->user()->profile?->avatar?->image_path
                        ? asset(auth()->user()->profile->avatar->image_path)
                        : asset('assets/images/default-avatar.png') }}"
                    alt="Foto profil"
                >
            </div>

        </div>

    </header>


    {{-- Layout Pembelajaran --}}
    <div class="learning-layout">

        {{-- Sidebar --}}
        <aside class="learning-sidebar">

            {{-- Informasi Level --}}
            <div class="learning-sidebar-header">

                <span>LEVEL {{ $level->order }}</span>

                <h5>{{ $level->title }}</h5>

            </div>


            {{-- Navigasi Pembelajaran --}}
            <nav class="learning-navigation">

                {{-- Pendahuluan --}}
                <a href="#pendahuluan" class="learning-nav-link active">
                    Pendahuluan
                </a>


                {{-- Daftar Misi --}}
                <div class="learning-mission-menu">

                    <button type="button"
                        class="learning-menu-heading"
                        id="learningMissionToggle"
                        aria-expanded="true">

                        <div class="learning-mission-title">
                            <span>
                                Misi Pembelajaran
                            </span>
                        </div>
                        <i class="bi bi-chevron-down mission-chevron"></i>

                    </button>

                    <div class="learning-mission-list" id="learningMissionList">

                        @forelse ($missions as $mission)

                            <div class="learning-mission-item">

                                <span class="mission-status-icon">
                                    <i class="bi bi-circle"></i>
                                </span>

                                <span>{{ ucfirst($mission->type) }}</span>

                            </div>

                        @empty

                            <span class="learning-empty-mission">
                                Belum ada misi tersedia.
                            </span>

                        @endforelse

                    </div>

                </div>

            </nav>


            {{-- Tombol Kembali --}}
            <div class="learning-sidebar-footer">

                <a href="{{ route('siswa.detail.course', $course->id) }}">
                    <i class="bi bi-box-arrow-left"></i>
                    Kembali ke course
                </a>

            </div>

        </aside>


        <div class="learning-sidebar-overlay" id="learningSidebarOverlay"></div>


        {{-- Konten Utama --}}
        <main class="learning-main-content">

            {{-- Pendahuluan --}}
            <div class="learning-content-wrapper" id="pendahuluan">

                <div class="learning-content-header">
                    <h6>Deskripsi Level</h6>
                </div>

                <div class="learning-content-body">

                    {{-- Deskripsi --}}
                    <div class="learning-description">

                        {!! nl2br(e($level->description ?: 'Belum ada deskripsi level.')) !!}

                    </div>


                    {{-- Tujuan Pembelajaran --}}
                    <div class="learning-objectives">

                        <h6>
                            Setelah menyelesaikan level ini, kamu diharapkan mampu:
                        </h6>

                        <div class="learning-objective-content">

                            @if ($level->learning_objective)

                                {!! nl2br(e($level->learning_objective)) !!}

                            @else

                                <p>Belum ada tujuan pembelajaran.</p>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </main>

    </div>

    <footer class="learning-bottom-bar">
        <a href="#" class="learning-prev-btn">
            <i class="bi bi-arrow-left"></i>
            <span>Sebelumnya</span>
        </a>

        <a href="#" class="learning-next-btn">
            <span>Selanjutnya</span>
            <i class="bi bi-arrow-right"></i>
        </a>
    </footer>

</section>
