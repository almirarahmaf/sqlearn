@extends('layouts.main')

@section('title', 'SQLearn - Edit Course')

@section('content')

    {{-- Sidebar --}}
    @include('components.guru-sidebar')

    {{-- Main Wrapper --}}
    <div class="guru-wrapper">

        {{-- Navbar --}}
        @include('components.guru-navbar')

        {{-- Edit Course Content --}}
        @include('components.guru-course-edit-section')

    </div>

    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

@endsection