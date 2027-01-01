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