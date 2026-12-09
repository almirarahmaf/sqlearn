@extends('layouts.main')

@section('content')
    {{-- Navbar --}}
    @include('components.auth-navbar')

    {{-- Register Section --}}
    @include('components.register')
@endsection