
@extends('layouts.main')

@section('title', 'SQLearn')

@section('content')

    {{-- Navbar --}}
    @include('components.landing-navbar')

    {{-- Hero Section --}}
    @include('components.hero-section')

    {{-- About Section --}}
    @include('components.about')

    {{-- FAQ Section --}}
    @include('components.faq')

    {{-- Developer Section --}}
    @include('components.developer')

    {{-- Asset Credits Section --}}
    @include('components.credit')

    {{-- Footer --}}
    @include('components.footer')

@endsection
