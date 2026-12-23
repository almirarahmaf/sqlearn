@extends('layouts.main')

@section('title', 'SQLearn - Detail Course')

@section('content')

    {{-- Navbar --}}
    @include('components.siswa-navbar')

    {{-- Detail Course --}}
    @include('components.siswa-course-detail-section')

@endsection