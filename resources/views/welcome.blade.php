@extends('layout')

@section('title', 'Welcome to MyAlter')

@section('content')
<style>
    .hero-section {
        height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                    url('/assets/img/anime-bg.jpg') no-repeat center center fixed;
        background-size: cover;
        color: white;
        text-align: center;
        position: relative;
    }
    .hero-content {
        width: 100%;
        z-index: 2;
        animation: fadeIn 1.5s ease-out;
    }
    .main-content { padding: 2rem 0; background-color: #f8f9fa; }
    .content-card { transition: all 0.4s ease; border-radius: 10px; overflow: hidden; }
    .content-card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
    .character-card .card-img-top { height: 350px; object-fit: cover; object-position: top; }
    .japanese-text { font-family: 'MS Gothic', sans-serif; font-size: 1.2rem; letter-spacing: 1px; }
    .btn-cta { padding: 0.75rem 2rem; border-radius: 50px; transition: all 0.3s ease; }
    .section-title { font-weight: 700; text-transform: uppercase; margin-bottom: 30px; }
    .section-title:after { content: ''; display: block; margin: 0 auto; width: 80px; height: 3px; background: linear-gradient(to right, #0d6efd, #6f42c1); }
</style>

<!-- Hero -->
<div class="hero-section">
    <div class="container hero-content">
        <h1 class="display-3 fw-bold mb-4">Welcome to MyAlter</h1>
        <p class="japanese-text lead mb-5">幸せは絶対的である (Kōfuku wa zettai-tekidearu)</p>
        <p class="fs-5 mb-5">"Happiness is absolute" - Join our anime and manga community today</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="#" class="btn btn-primary btn-cta"><i class="fas fa-sign-in-alt me-2"></i> Login</a>
            <a href="#" class="btn btn-outline-light btn-cta"><i class="fas fa-user-plus me-2"></i> Register</a>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <!-- Dummy Popular Anime -->
        <h2 class="section-title">Popular Anime</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card content-card h-100">
                    <img src="/assets/img/dummy/anime1.jpg" class="card-img-top" alt="Anime 1">
                    <div class="card-body">
                        <h5 class="card-title">Anime Title</h5>
                        <p class="card-text">Deskripsi singkat anime...</p>
                    </div>
                </div>
            </div>
            <!-- Tambah card lain sesuai kebutuhan -->
        </div>

        <!-- Dummy Popular Manga -->
        <h2 class="section-title mt-5">Popular Manga</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card content-card h-100">
                    <img src="/assets/img/dummy/manga1.jpg" class="card-img-top" alt="Manga 1">
                    <div class="card-body">
                        <h5 class="card-title">Manga Title</h5>
                        <p class="card-text">Deskripsi singkat manga...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dummy Characters -->
        <h2 class="section-title mt-5">Popular Characters</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card content-card character-card h-100">
                    <img src="/assets/img/dummy/char1.jpg" class="card-img-top" alt="Character 1">
                    <div class="card-body">
                        <h5 class="card-title">Character Name</h5>
                        <p class="card-text">Deskripsi singkat karakter...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
