<nav class="navbar navbar-expand-lg navbar-dark siswa-navbar">
    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            SQLearn<span>.</span>
        </a>

        {{-- Toggle Mobile --}}
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSQLearn"
            aria-controls="navbarSQLearn"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu --}}
        <div class="collapse navbar-collapse" id="navbarSQLearn">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="">
                        Dasboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.course', 'siswa.detail.course') ? 'active' : '' }}" 
                        href="{{ route('siswa.course') }}">
                        Course
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="">
                        Hasil Belajar
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="">
                        Evaluasi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route ('siswa.editor') }}">
                        Editor
                    </a>
                </li>

                {{-- Profile Dropdown --}}
                <div class="dropdown profile-dropdown ms-lg-4">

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

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Logout
                                </button>
                            </form>
                        </li>

                    </ul>

                </div>
            </ul>
        </div>

    </div>
</nav>
