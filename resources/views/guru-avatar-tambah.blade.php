@extends('layouts.main')

@section('title', 'SQLearn - Avatar')

@section('content')

    {{-- Sidebar --}}
    @include('components.guru-sidebar')

    {{-- Main Wrapper --}}
    <div class="guru-wrapper">

        {{-- Navbar --}}
        @include('components.guru-navbar')

        {{-- Tambah avatar Content --}}
        @include('components.guru-avatar-tambah-section')

    </div>

    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

@endsection
