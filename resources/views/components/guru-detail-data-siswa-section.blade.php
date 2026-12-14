<section class="detail-data-siswa-section">
        {{-- Main Content --}}
        <main class="guru-content">

            <div class="container-fluid">

                {{-- Page Header --}}
                <div class="mb-4">
                    <a href="{{ route('data.siswa') }}" class="back-link">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali</span>
                    </a>

                    <h4 class="fw-bold">Detail Siswa</h4>

                    <p class="text-muted">
                        Informasi lengkap akun siswa SQLearn.
                    </p>
                </div>

                
                {{-- Student Information --}}
                <div class="student-detail-card">

                    <div class="student-profile-image">
                        @if ($student->profile?->avatar)
                            <img
                                src="{{ asset($student->profile->avatar->image_path) }}"
                                alt="Foto {{ $student->name }}"
                            >
                        @else
                            <div class="student-profile-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        @endif
                    </div>

                    <div class="student-information">

                        {{-- Personal Information --}}
                        <div class="student-info-group">

                            <div class="student-info-item">
                                <label>Nama Lengkap</label>
                                <p>{{ $student->name }}</p>
                            </div>

                            <div class="student-info-item">
                                <label>Email</label>
                                <p>{{ $student->email }}</p>
                            </div>

                        </div>

                        {{-- School Information --}}
                        <div class="student-info-group">

                            <div class="student-info-item">
                                <label>Nama Sekolah</label>
                                <p>{{ $student->profile?->school_name ?? '-' }}</p>
                            </div>

                            <div class="student-info-item">
                                <label>Tanggal Bergabung</label>
                                <p>{{ $student->created_at?->format('d F Y') ?? '-' }}</p>
                            </div>

                        </div>

                    </div>

                </div>


            </div>

        </main>
</section>
