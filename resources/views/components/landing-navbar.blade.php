<nav class="navbar navbar-expand-lg navbar-dark landing-navbar">
    <div class="container-fluid px-4 px-lg-5">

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
                    <a class="nav-link active" href="#beranda">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#tentang">
                        Tentang
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#faq">
                        FAQ
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#developer">
                        Pengembang
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#atribusi">
                        Atribusi
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>
