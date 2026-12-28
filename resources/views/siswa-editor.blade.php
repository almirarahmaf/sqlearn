@extends('layouts.main')

@section('title', 'SQLearn - SQL Editor')

@section('content')

    {{-- Navbar --}}
    @include('components.siswa-navbar')

    {{-- Course Content --}}
    @include('components.siswa-editor-section')
    
@endsection