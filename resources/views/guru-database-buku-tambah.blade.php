@extends('layouts.main')

@section('title', 'SQLearn - Tambah Data Buku')

@section('content')

    {{-- Sidebar --}}
    @include('components.guru-sidebar')

    {{-- Main Wrapper --}}
    <div class="guru-wrapper">

        {{-- Navbar --}}
        @include('components.guru-navbar')

        {{-- Content --}}
        @include('components.guru-database-buku-tambah-section')

    </div>

    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

@endsection