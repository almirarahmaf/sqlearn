
@extends('layouts.main')

@section('title', 'SQLearn')

@section('content')

    {{-- Navbar --}}
    @include('components.landing-navbar')

    {{-- Hero Section --}}
    @include('components.hero-section')

    {{-- About Section --}}
    @include('components.about')

    {{-- Features Section --}}

    {{-- FAQ Section --}}
    @include('components.faq')

    {{-- Features Section --}}

    {{-- Developer Section --}}
    @include('components.developer')

    {{-- Asset Credits Section --}}
    @include('components.credit')

    {{-- Contact Section --}}

    {{-- Footer --}}
    <footer>
    </footer>

@endsection
