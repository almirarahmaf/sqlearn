@extends('layouts.main')

@section('title', 'SQLearn - Register')

@section('content')
    {{-- Navbar --}}
    @include('components.auth-navbar')

    {{-- Register Section --}}
    @include('components.register')
@endsection