@extends('layouts.main')

@section('title', 'Dashboard Siswa')

@section('content')

    {{-- Navbar --}}
    {{-- @include('components.dashboard-navbar') --}}

    {{-- Dashboard Section --}}
    <section class="dashboard-section">
        <div class="container">

            <div class="dashboard-card">

                <div class="dashboard-header">
                    <h2>Selamat Datang, {{ Auth::user()->name }}</h2>
                    <p>Ini adalah halaman dashboard untuk siswa. Anda dapat melihat materi, mengerjakan tugas, dan melihat progress belajar Anda.</p>
                </div>

                {{-- Dashboard Content --}}
                <div class="dashboard-content">
                    {{-- Tambahkan konten dashboard di sini --}}
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>

        </div>
    </section>