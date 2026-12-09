@extends('layouts.main')

@section('title', 'SQLearn - Profile Complete')

@section('content')

    {{-- Navbar Profile  --}}
    @include('components.auth-navbar')

    {{-- Profile Section --}}
    @include('components.profile-complete-section')
@endsection