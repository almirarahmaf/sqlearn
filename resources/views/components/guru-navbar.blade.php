<nav class="navbar navbar-expand-lg navbar-dark guru-navbar">
    <div class="container-fluid">
        {{-- Toggle Sidebar --}}
        <button
            class="btn sidebar-toggle"
            type="button"
            id="sidebarToggle"
            aria-label="Buka atau tutup sidebar"
            aria-controls="guruSidebar"
            aria-expanded="false"
        >
            <i class="bi bi-list"></i>
        </button>

        {{-- Brand Panel Guru --}}
        <div class="guru-brand">
            <span>Panel Guru</span>
        </div>

        {{-- Profile Dropdown --}}
        <div class="dropdown profile-dropdown ms-auto">

            <button
                class="btn profile-button dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                <img
                    src="{{ asset(auth()->user()->profile->avatar->image_path) }}"
                    alt="Profile"
                    class="profile-avatar"
                >
            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>
                    <a class="dropdown-item" href="{{ route('edit.profile') }}">
                        <i class="bi bi-person me-2"></i>
                        Edit Profile
                    </a>
                </li>

                {{-- <li><hr class="dropdown-divider"></li> --}}

                {{-- <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout
                        </button>
                    </form>
                </li> --}}

            </ul>
        </div>

    </div>
</nav>
