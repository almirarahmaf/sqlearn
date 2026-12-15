@extends('layouts.main')

@section('title', 'SQLearn - Avatar')

@section('content')

    {{-- Sidebar --}}
    @include('components.guru-sidebar')

    {{-- Main Wrapper --}}
    <div class="guru-wrapper">

        {{-- Navbar --}}
        @include('components.guru-navbar')

        {{-- Avatar Content --}}
        @include('components.guru-avatar-section')

    </div>

    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

@endsection
