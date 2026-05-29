@extends('layouts.template')

@section('styles')
    <style>
        body,
        html {
            background-color: #f4f7fb;
        }

        .hero-section {
            background: linear-gradient(135deg, #0d6efd, #4f8cff);
            color: white;
            border-radius: 20px;
            padding: 50px;
            overflow: hidden;
            position: relative;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            top: -80px;
            right: -80px;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .hero-text {
            font-size: 1rem;
            line-height: 1.8;
            opacity: 0.95;
        }

        .stat-card {
            border: none;
            border-radius: 18px;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: auto;
        }

        .feature-box {
            background: white;
            padding: 25px;
            border-radius: 18px;
            transition: 0.3s;
            height: 100%;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }
    </style>
@endsection

@section('content')
<div class="container py-4">

    {{-- HERO --}}
    <div class="hero-section shadow-lg mb-4">

        <div class="row align-items-center">

            <div class="col-md-8 position-relative" style="z-index:2;">
                <h1 class="hero-title mb-3">
                    <i class="fa-solid fa-earth-asia"></i>
                    Aplikasi Geospasial CRUD
                </h1>

                <p class="hero-text">
                    Aplikasi ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Geografis dan Web Lanjut.
                    Sistem menggunakan Laravel, PostgreSQL, dan Leaflet JS untuk mengelola data spasial
                    berupa point, polyline, dan polygon secara interaktif.
                </p>

                <div class="mt-4">
                    <a href="{{ route('peta') }}" class="btn btn-light btn-lg me-2">
                        <i class="fa-solid fa-map-location-dot"></i>
                        Buka Peta
                    </a>

                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Login
                    </a>
                </div>
            </div>

            <div class="col-md-4 text-center position-relative" style="z-index:2;">
                <i class="fa-solid fa-globe"
                   style="font-size: 180px; opacity:0.15;"></i>
            </div>

        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-4 mb-4">

        {{-- POINT --}}
        <div class="col-md-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body text-center">

                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mb-3">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <h5>Jumlah Point</h5>

                    <h1 class="fw-bold text-primary">
                        {{ $points_count }}
                    </h1>

                </div>
            </div>
        </div>

        {{-- POLYLINE --}}
        <div class="col-md-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body text-center">

                    <div class="stat-icon bg-success bg-opacity-10 text-success mb-3">
                        <i class="fa-solid fa-route"></i>
                    </div>

                    <h5>Jumlah Polyline</h5>

                    <h1 class="fw-bold text-success">
                        {{ $polylines_count }}
                    </h1>

                </div>
            </div>
        </div>

        {{-- POLYGON --}}
        <div class="col-md-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body text-center">

                    <div class="stat-icon bg-warning bg-opacity-10 text-warning mb-3">
                        <i class="fa-solid fa-draw-polygon"></i>
                    </div>

                    <h5>Jumlah Polygon</h5>

                    <h1 class="fw-bold text-warning">
                        {{ $polygons_count }}
                    </h1>

                </div>
            </div>
        </div>

        {{-- USER --}}
        <div class="col-md-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body text-center">

                    <div class="stat-icon bg-danger bg-opacity-10 text-danger mb-3">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <h5>Jumlah User</h5>

                    <h1 class="fw-bold text-danger">
                        {{ $users_count }}
                    </h1>

                </div>
            </div>
        </div>

    </div>

    {{-- FITUR --}}
    <div class="row g-4">

        <div class="col-md-4">
            <div class="feature-box">
                <h4>
                    <i class="fa-solid fa-map text-primary"></i>
                    Peta Interaktif
                </h4>

                <p class="text-muted mt-3">
                    Menampilkan visualisasi data spasial menggunakan Leaflet JS
                    secara responsif dan interaktif.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box">
                <h4>
                    <i class="fa-solid fa-pen-to-square text-success"></i>
                    CRUD Data
                </h4>

                <p class="text-muted mt-3">
                    Mendukung pengelolaan data point, polyline, dan polygon
                    dengan fitur tambah, edit, dan hapus data.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box">
                <h4>
                    <i class="fa-solid fa-shield-halved text-danger"></i>
                    Authentication
                </h4>

                <p class="text-muted mt-3">
                    Sistem login pengguna untuk menjaga keamanan dan
                    pengelolaan data geografis.
                </p>
            </div>
        </div>

    </div>

</div>
@endsection
