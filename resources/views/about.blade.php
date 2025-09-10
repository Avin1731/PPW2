@extends('layout')

@section('title', 'About MyAlter')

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
    }
    .main-content { padding: 3rem 0; background-color: #f8f9fa; }
    .team-card { transition: transform 0.3s ease; }
    .team-card:hover { transform: translateY(-5px); }
    .team-img-container { width: 150px; height: 150px; margin: 0 auto 1rem; border-radius: 50%; overflow: hidden; border: 3px solid #0dcaf0; }
    .team-img { width: 100%; height: 100%; object-fit: cover; }
    .japanese-text { font-family: 'MS Gothic', sans-serif; font-size: 1.2rem; }
</style>

<!-- Hero -->
<div class="hero-section">
    <div class="container hero-content text-center">
        <h1 class="display-3 fw-bold mb-4">About MyAlter</h1>
        <p class="lead fs-4 japanese-text mb-5">幸せは絶対的である (Kōfuku wa zettai-tekidearu)</p>
        <p class="fs-5 mb-5">"Happiness is absolute" - Our guiding principle</p>
        <a href="#main-content" class="btn btn-light btn-lg mt-4"><i class="fas fa-arrow-down me-2"></i> Learn More</a>
    </div>
</div>

<!-- Main Content -->
<div id="main-content" class="main-content">
    <div class="container">
        <div class="card shadow">
            <div class="card-body">
                <h2 class="mb-4 text-center">Our Story</h2>
                <p class="lead text-center">Born from passion, built for fans</p>
                <p>MyAlter was founded in 2025 with a simple mission: to create the most comprehensive and user-friendly database for anime and manga enthusiasts worldwide.</p>
                <div class="text-center my-5">
                    <img src="/assets/img/dummy/about-story.png" class="img-fluid rounded" alt="Our Story" style="max-height: 300px;">
                </div>

                <h2 class="mb-4 mt-5 text-center">Meet The Team</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card team-card">
                            <div class="card-body text-center">
                                <div class="team-img-container">
                                    <img src="/assets/img/dummy/team1.png" class="team-img" alt="Member">
                                </div>
                                <h5>Superadmin</h5>
                                <p class="text-muted">Lead Developer</p>
                            </div>
                        </div>
                    </div>
                    <!-- Tambah member lainnya -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection