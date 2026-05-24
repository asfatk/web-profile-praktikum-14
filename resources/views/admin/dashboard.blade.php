@extends('admin.layouts.app')

@section('content')

<style>

    body{
        background: #f4f7fc;
    }

    .dashboard-card{
        transition: all 0.35s ease;
        border-radius: 24px;
        overflow: hidden;
        border: none;
    }

    .dashboard-card:hover{
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important;
    }

    .card-icon{
        width: 80px;
        height: 80px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .welcome-section{
        background: linear-gradient(135deg, #4e73df, #224abe);
        border-radius: 30px;
        overflow: hidden;
        position: relative;
    }

    .welcome-section::before{
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
        top: -120px;
        right: -100px;
    }

    .welcome-section::after{
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
        bottom: -100px;
        left: -70px;
    }

    .mini-card{
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(8px);
        border-radius: 18px;
        padding: 18px;
        transition: 0.3s;
        border: 1px solid rgba(255,255,255,0.15);
    }

    .mini-card:hover{
        transform: translateY(-5px);
        background: rgba(255,255,255,0.18);
    }

    .welcome-text{
        line-height: 1.9;
        opacity: 0.92;
        font-size: 17px;
    }

    .dashboard-title{
        font-weight: 800;
        color: #2d3748;
    }

    .subtitle{
        color: #718096;
        font-size: 15px;
    }

    .news-icon{
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        backdrop-filter: blur(10px);
    }

</style>

<!-- PAGE HEADER -->
<div class="d-sm-flex align-items-center justify-content-between mb-5">

    <div>

        <h1 class="h2 dashboard-title mb-2">

            Dashboard Admin

        </h1>

        <p class="subtitle mb-0">

            Kelola seluruh portal berita dengan tampilan modern dan realtime.

        </p>

    </div>

</div>

<!-- STATISTIC CARD -->
<div class="row">

    <!-- USER -->
    <div class="col-xl-4 col-md-6 mb-4">

        <div class="card shadow-lg dashboard-card h-100">

            <div class="card-body p-4">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <div class="text-uppercase text-primary font-weight-bold mb-2">

                            Total Pengguna

                        </div>

                        <div class="display-4 font-weight-bold text-dark">

                            {{ \App\Models\User::count() }}

                        </div>

                    </div>

                    <div class="card-icon bg-primary">

                        <i class="fas fa-users fa-2x text-white"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- KATEGORI -->
    <div class="col-xl-4 col-md-6 mb-4">

        <div class="card shadow-lg dashboard-card h-100">

            <div class="card-body p-4">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <div class="text-uppercase text-success font-weight-bold mb-2">

                            Total Kategori

                        </div>

                        <div class="display-4 font-weight-bold text-dark">

                            {{ \App\Models\Category::count() }}

                        </div>

                    </div>

                    <div class="card-icon bg-success">

                        <i class="fas fa-folder fa-2x text-white"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- BERITA -->
    <div class="col-xl-4 col-md-6 mb-4">

        <div class="card shadow-lg dashboard-card h-100">

            <div class="card-body p-4">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <div class="text-uppercase text-danger font-weight-bold mb-2">

                            Total Berita

                        </div>

                        <div class="display-4 font-weight-bold text-dark">

                            {{ \App\Models\Article::count() }}

                        </div>

                    </div>

                    <div class="card-icon bg-danger">

                        <i class="fas fa-newspaper fa-2x text-white"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- WELCOME SECTION -->
<div class="row">

    <div class="col-lg-12">

        <div class="card border-0 shadow-lg welcome-section text-white">

            <div class="card-body p-5 position-relative">

                <div class="row align-items-center">

                    <!-- LEFT -->
                    <div class="col-lg-7">

                        <h1 class="font-weight-bold mb-4">

                            Selamat Datang di Portal Berita 👋

                        </h1>

                        <p class="welcome-text mb-5">

                            Sistem admin modern berbasis Laravel 12
                            untuk mengelola berita, kategori,
                            dan pengguna dengan cepat,
                            realtime, serta tampilan profesional.

                        </p>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <div class="mini-card">

                                    <h5 class="font-weight-bold">

                                        <i class="fas fa-bolt mr-2"></i>
                                        Realtime System

                                    </h5>

                                    <small>

                                        Statistik otomatis langsung dari database.

                                    </small>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <div class="mini-card">

                                    <h5 class="font-weight-bold">

                                        <i class="fas fa-shield-alt mr-2"></i>
                                        Secure Admin

                                    </h5>

                                    <small>

                                        Sistem login dan validasi data aman.

                                    </small>

                                </div>

                            </div>

                        </div>

                        <div class="mt-4">

                            <a href="{{ route('articles.index') }}"
                               class="btn btn-light btn-lg rounded-pill shadow px-5 py-3">

                                <i class="fas fa-newspaper mr-2"></i>

                                Kelola Berita

                            </a>

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="col-lg-5 text-center mt-5 mt-lg-0">

                        <div class="news-icon shadow-lg">

                            <i
                                class="fas fa-newspaper text-white"
                                style="font-size:85px;"
                            ></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection