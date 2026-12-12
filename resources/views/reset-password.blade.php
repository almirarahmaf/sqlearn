@extends('layouts.main')

@section('title', 'SQLearn - Reset Password')

@section('content')

    {{-- Navbar --}}
    @include('components.auth-navbar')

    {{-- Reset Password Section --}}
    @include('components.reset-password-section')

@endsection