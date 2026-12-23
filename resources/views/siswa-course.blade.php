@extends('layouts.main')

@section('title', 'SQLearn - Course')

@section('content')

    {{-- Navbar --}}
    @include('components.siswa-navbar')

    {{-- Course Content --}}
    @include('components.siswa-course-section')
    
@endsection