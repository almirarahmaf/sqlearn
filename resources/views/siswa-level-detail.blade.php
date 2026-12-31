@extends('layouts.main')

@section('title', 'SQLearn - ' . $level->title)

@section('content')

    {{-- Navbar --}}
    {{-- @include('components.siswa-navbar') --}}

    {{-- Course Content --}}
    @include('components.siswa-level-detail-section')
    
@endsection