
<aside class="guru-sidebar" id="guruSidebar">

    {{-- Sidebar Header --}}
    <div class="sidebar-header">
        <a href="{{ route('dashboard.guru') }}" class="sidebar-brand">
            SQLearn<span>.</span>
        </a>
    </div>

    {{-- Sidebar Menu --}}
    <div class="sidebar-menu">

        {{-- Menu Utama --}}
        <div class="sidebar-group">
            <p class="sidebar-heading">UTAMA</p>

            <a href="{{ route('siswa.detail.level', ['course' => $course->id, 'level' => $level->id]) }}">
                class="sidebar-link {{ request()->routeIs('dashboard.guru') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </div>

        {{-- Menu Manajemen --}}
        <div class="sidebar-group">
            <p class="sidebar-heading">MANAJEMEN</p>

            <a href="{{ route('data.siswa') }}"
                class="sidebar-link {{ request()->routeIs('data.siswa', 'detail.data.siswa', 'edit.data.siswa', 'update.data.siswa') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Data Siswa</span>
            </a>

            <a href="{{ route('course') }}"
                class="sidebar-link {{ request()->routeIs('course', 'tambah.course', 'detail.course', 'tambah.level', 'detail.level', 'edit.level', 'detail.mission', 'edit.mission') ? 'active' : '' }}">

                <i class="bi bi-book"></i>
                <span>Course</span>
            </a>

            <a href="{{ route('evaluasi') }}" 
                class="sidebar-link {{ request()->routeIs('evaluasi', 'tambah.evaluasi', 'detail.evaluasi', 'edit.evaluasi', 'edit.soal.evaluasi', 'tambah.soal.evaluasi') ? 'active' : '' }}">

                <i class="bi bi-clipboard"></i>
                <span>Evaluasi</span>
            </a>

            <a href="{{ route('database') }}"
                class="sidebar-link {{ request()->routeIs('database', 'tambah.database.buku', 'edit.database.buku', 'tambah.database.pengunjung', 'edit.database.pengunjung') ? 'active' : '' }}">
                <i class="bi bi-database"></i>
                <span>Database</span>
            </a>

            <a href="{{ route('avatar') }}"
                class="sidebar-link {{ request()->routeIs('avatar', 'tambah.avatar', 'edit.avatar') ? 'active' : '' }}">

                <i class="bi bi-person-bounding-box"></i>
                <span>Avatar</span>
            </a>

            <a href="{{ route('badge') }}" 
                class="sidebar-link {{ request()->routeIs('badge', 'tambah.badge', 'edit.badge') ? 'active' : '' }}">
                
                <i class="bi bi-award"></i>
                <span>Badge</span>
            </a>
        </div>

        {{-- Menu Monitoring --}}
        <div class="sidebar-group">
            <p class="sidebar-heading">MONITORING</p>

            <a href="#" class="sidebar-link">
                <i class="bi bi-graph-up"></i>
                <span>Analisis Pembelajaran</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="bi bi-trophy"></i>
                <span>Leaderboard</span>
            </a>

        </div>

    </div>

    {{-- Sidebar Footer --}}
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="sidebar-link">
                <i class="bi bi-box-arrow-left"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>

</aside>
