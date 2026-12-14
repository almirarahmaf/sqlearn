@extends('layouts.main')

@section('title', 'SQLearn - Edit Profile')

@section('content')

    @if (auth()->user()->role === 'guru')
        {{-- Sidebar Guru --}}
        @include('components.guru-sidebar')

        {{-- Main Wrapper Guru --}}
        <div class="guru-wrapper">

            {{-- Navbar Guru --}}
            @include('components.guru-navbar')

            {{-- Edit Profile Section --}}
            @include('components.edit-profile-section')

            {{-- Change Password Section --}}
            @include('components.change-password-section')

        </div>

        {{-- Sidebar Overlay --}}
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @else

        {{-- Navbar Siswa --}}
        @include('components.siswa-navbar')

        {{-- Edit Profile Section --}}
        @include('components.edit-profile-section')

        {{-- Change Password Section --}}
        @include('components.change-password-section')

    @endif

@endsection