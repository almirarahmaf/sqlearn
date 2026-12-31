{{-- Daftar Level --}}
<div class="course-level-section">

    <div class="level-header">
        <div>
            <h5>Daftar Level</h5>
            <p>Kelola level pembelajaran dalam course ini.</p>
        </div>

        <a href="{{ route('tambah.level', $course->id) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Level
        </a>
    </div>

    <div class="level-grid">

        @forelse ($levels as $level)

            <div class="level-card">

                <div class="level-card-top">
                    <span class="level-number">
                        Level {{ $level->order }}
                    </span>

                    @if ($level->badge)
                        <img
                            src="{{ asset($level->badge->image_path) }}"
                            alt="{{ $level->badge->name }}"
                            class="level-badge-image"
                        >
                    @else
                        <div class="level-badge-placeholder">
                            <i class="bi bi-award"></i>
                        </div>
                    @endif
                </div>

                <div class="level-card-body">
                    <h6>{{ $level->title }}</h6>

                    <div class="description">
                        <p>
                            {{ $level->description ?: 'Belum ada deskripsi level.' }}
                        </p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="level-card-actions">
                    <a href="{{ route('detail.level', [$course->id, $level->id]) }}"
                        class="btn btn-level-detail">
                        Detail
                    </a>

                    <a href="{{ route('edit.level', [$course->id, $level->id]) }}"
                        class="btn btn-level-edit">
                        Edit
                    </a>

                    <form action="{{ route('hapus.level', [$course->id, $level->id]) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus level ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-level-delete">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>

        @empty

            <div class="level-empty">
                <i class="bi bi-layers"></i>
                <h6>Belum Ada Level</h6>
                <p>Tambahkan level pertama untuk memulai pembelajaran.</p>
            </div>

        @endforelse

    </div>

</div>