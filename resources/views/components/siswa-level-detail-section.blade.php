<main class="learning-main-content">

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