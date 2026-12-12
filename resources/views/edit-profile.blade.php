@extends ('layouts.main')

@section('title', 'SQLearn - Edit Profile')

@section('content')
    {{-- Navbar Edit Profile  --}}
    @include('components.siswa-navbar')
    
    {{-- Edit Profile Section --}}
    @include('components.edit-profile-section')

    {{-- Change Password Section --}}
    @include('components.change-password-section')
@endsection