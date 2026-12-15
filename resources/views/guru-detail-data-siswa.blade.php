
@extends('layouts.main')

@section('title', 'SQLearn - Detail Data Siswa')

@section('content')

    {{-- Sidebar --}}
    @include('components.guru-sidebar')

    {{-- Main Wrapper --}}
    <div class="guru-wrapper">

        {{-- Navbar --}}
        @include('components.guru-navbar')

        {{-- Dashboard Content --}}
        @include('components.guru-detail-data-siswa-section')

    </div>

    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

@endsection
