
@extends('layouts.main')

@section('title', 'SQLearn - Login')

@section('content')

    {{-- Navbar --}}
    @include('components.auth-navbar')

    {{-- Login Section --}}
    <section class="login-section">
        <div class="container">

            <div class="login-card">

                <div class="login-header">
                    <h2>Selamat Datang!</h2>
                    <p>Masukan email dan password untuk melanjutkan perjalanan belajar SQL Anda.</p>
                </div>

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    @if($errors->any())
                        <div class="alert alert-danger login-alert">
                            @foreach($errors->all() as $item)
                                <div>{{ $item }}</div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            value="{{ old('email', Cookie::get('remember_email')) }}"
                            {{-- value="{{ old('email') }}" --}}
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="Masukkan email Anda"
                            required
                        >
                    </div>

                    {{-- Password --}}
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                placeholder="Masukkan password Anda"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>


                    {{-- Remember Me & Forgot Password --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div class="form-check">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                id="remember"
                                name="remember"
                                value="1"
                                checked
                            >
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>

                        <a href="#" class="forgot-password">Forgot Password?</a>

                    </div>

                    {{-- Login Button --}}
                    <button type="submit" class="btn btn-login w-100">Login</button>
                </form>

                {{-- Register Link --}}
                <div class="register-link">
                    <p>
                        Don't have an account?
                        <a href="#">Sign Up</a>
                    </p>
                </div>

            </div>

        </div>
    </section>

@endsection
