<aside class="learning-sidebar">

    {{-- Informasi Level --}}
    <div class="learning-sidebar-header">

        <span>LEVEL {{ $level->order }}</span>

        <h5>{{ $level->title }}</h5>

    </div>

    {{-- Navigasi Pembelajaran --}}
    <nav class="learning-navigation">


        {{-- Pendahuluan --}}
        <a href="{{ route('siswa.detail.level', ['course' => $course->id, 'level' => $level->id]) }}"
            class="learning-nav-link {{ request()->routeIs('siswa.detail.level') ? 'active' : '' }}">
            Pendahuluan
        </a>

        {{-- Daftar Misi --}}
        <div class="learning-mission-menu">

            <button type="button"
                class="learning-menu-heading"
                id="learningMissionToggle"
                aria-expanded="true">

                <div class="learning-mission-title">
                    <span>Misi Pembelajaran</span>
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