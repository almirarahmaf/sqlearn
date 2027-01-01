@extends('layouts.main')

@section('title', 'SQLearn - ' . $level->title)

@section('content')

    <section class="siswa-learning-section">

        {{-- Topbar --}}
        @include('components.siswa-learning.topbar')

        {{-- Layout Pembelajaran --}}
        <div class="learning-layout">

            {{-- Sidebar --}}
            @include('components.siswa-learning.sidebar')

            {{-- Konten Utama --}}
            @include('components.siswa-level-detail-section')

        </div>

        {{-- Bottom Bar --}}
        @include('components.siswa-learning.bottom-bar')

    </section>
    
@endsection