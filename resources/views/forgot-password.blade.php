@extends('layouts.main')

@section('title', 'SQLearn - Lupa Password')

@section('content')

    {{-- Navbar --}}
    @include('components.auth-navbar')

    {{-- Forgot Password Section --}}
    @include('components.forgot-password-section')

@endsection