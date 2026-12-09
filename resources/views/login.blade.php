@extends('layouts.main')

@section('title', 'SQLearn - Login')

@section('content')

    {{-- Navbar --}}
    @include('components.auth-navbar')

    {{-- Login Section --}}
    @include('components.login')

@endsection
