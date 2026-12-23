@extends('layouts.main')

@section('title', 'SQLearn - Edit Soal Evaluasi')

@section('content')

    {{-- Sidebar --}}
    @include('components.guru-sidebar')

    {{-- Main Wrapper --}}
    <div class="guru-wrapper">

        {{-- Navbar --}}
        @include('components.guru-navbar')

        {{-- Tambah Evaluasi Content --}}
        @include('components.guru-evaluasi-edit-soal-section')

    </div>

    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

@endsection