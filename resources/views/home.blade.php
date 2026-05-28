<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RENI (Rental Iphone)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .hero-section {
            color: #fff;
            height: calc(100vh - 68px);
            min-height: 620px;
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at top left, rgba(87, 87, 87, 0.35), transparent 15%),
                        linear-gradient(135deg, #111827 0%, #1f2937 45%, #0f172a 100%);
        }

        .hero-carousel {
            position: absolute;
            inset: 0;
        }

        .hero-carousel .carousel-inner,
        .hero-carousel .carousel-item {
            height: 100%;
        }

        .hero-carousel .carousel-item {
            height: 100%;
            min-height: 620px;
            position: relative;
        }

        .hero-slide-backdrop {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 1;
            transform: scale(1.01);
        }

        .hero-slide-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.72), rgba(30, 64, 175, 0.26));
        }

        .hero-showcase {
            position: relative;
            z-index: 2;
            height: 100%;
            min-height: 620px;
            display: flex;
            align-items: center;
            padding: 4rem 0;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.16);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 999px;
            padding: 0.5rem 1rem;
            margin-bottom: 1rem;
            backdrop-filter: blur(10px);
        }

        .hero-slide-caption {
            text-align: left;
            max-width: 500px;
            background: rgba(15, 23, 42, 0.46);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            padding: 1rem 1.1rem;
            backdrop-filter: blur(14px);
        }

        .hero-slide-status {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            margin-bottom: 0.65rem;
        }

        .hero-slide-status.available {
            background: rgba(34, 197, 94, 0.92);
            color: #fff;
        }

        .hero-slide-status.unavailable {
            background: rgba(239, 68, 68, 0.92);
            color: #fff;
        }

        .hero-slide-caption .price {
            font-size: 1.35rem;
            font-weight: 800;
            margin-top: 0.5rem;
        }

        .hero-slide-features {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .hero-slide-feature {
            padding: 0.4rem 0.75rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.85rem;
            color: #fff;
        }

        .hero-product-frame {
            display: none;
        }

        .iphone-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
        }

        .iphone-card:hover {
            transform: translateY(-5px);
        }

        .iphone-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            object-position: center;
        }

        .price-text {
            font-size: 20px;
            font-weight: bold;
            color: #0d6efd;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 40px;
        }
    </style>
</head>
<body class="min-vh-100 d-flex flex-column">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">RENI (Rental Iphone)</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/catalog">Catalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard">Dashboard</a>
                </li>
            </ul>

            <div class="d-flex ms-lg-3 mt-3 mt-lg-0 align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Login</a>
                @else
                    <span class="text-white small me-2">{{ auth()->user()->name }}</span>
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm px-3">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm px-3">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>

<section class="hero-section">
    @if($featuredIphones->isNotEmpty())
        <div id="heroCarousel" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="3500">
            <div class="carousel-indicators">
                @foreach($featuredIphones as $index => $iphone)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" class="@if($index === 0) active @endif" @if($index === 0) aria-current="true" @endif aria-label="{{ $iphone->name }}"></button>
                @endforeach
            </div>

            <div class="carousel-inner">
                @foreach($featuredIphones as $index => $iphone)
                    <div class="carousel-item @if($index === 0) active @endif">
                        <div class="hero-slide-backdrop" style="background-image: url('{{ $iphone->hero_image }}');"></div>
                        <div class="hero-slide-overlay"></div>

                        <div class="container hero-showcase">
                            <div class="row w-100 align-items-center g-4">
                                <div class="col-lg-7 text-center text-lg-start">
                                    <span class="hero-badge">Available products on RENI</span>
                                    <h1 class="display-4 fw-bold">Sewa iPhone Terbaik</h1>
                                    <p class="lead mt-3">Harga terjangkau, unit premium, siap untuk harian maupun content creator</p>
                                    <div class="hero-slide-caption mx-lg-0 mx-auto">
                                        @if($iphone->available_stock > 0)
                                            <span class="hero-slide-status available">Tersedia</span>
                                        @else
                                            <span class="hero-slide-status unavailable">Habis</span>
                                        @endif
                                        <div class="fw-semibold fs-4">{{ $iphone->name }}</div>
                                        <div class="small text-white-50">{{ $iphone->storage }} &bull; {{ $iphone->color }}</div>
                                        <div class="price">Rp {{ number_format($iphone->price_day, 0) }}/hari</div>
                                        <div class="hero-slide-features">
                                            <span class="hero-slide-feature">{{ $iphone->condition }}</span>
                                            <span class="hero-slide-feature">{{ $iphone->available_stock }} unit ready</span>
                                            <span class="hero-slide-feature">Deposit refundable</span>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <a href="/catalog" class="btn btn-light btn-lg px-5">Mulai Sewa Sekarang</a>
                                    </div>
                                </div>

                                <div class="col-lg-5 hero-product-frame">
                                    <img src="{{ $iphone->hero_image }}" alt="{{ $iphone->name }}" loading="eager" fetchpriority="high">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    @else
        <div class="hero-carousel" style="background: linear-gradient(135deg, #0d6efd, #111827);"></div>
    @endif
</section>

<section class="py-5 flex-grow-1">
    <div class="container">
        <h2 class="section-title text-center">iPhone Tersedia</h2>

        <div class="row">
            @foreach($iphones as $iphone)
                <div class="col-md-3 mb-4">
                    <div class="card iphone-card shadow-sm h-100">
                        <img src="{{ $iphone->thumbnail_url }}" class="card-img-top iphone-image" alt="{{ $iphone->name }}">

                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold">{{ $iphone->name }}</h5>
                            <p class="text-muted mb-1">Storage: {{ $iphone->storage }}</p>
                            <p class="text-muted mb-3">Kondisi: {{ $iphone->condition }}</p>

                            <div class="mt-auto">
                                <p class="price-text">Rp {{ number_format($iphone->price_day) }}/hari</p>
                                <a href="/iphone/{{ $iphone->slug }}" class="btn btn-dark w-100">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<footer class="bg-dark text-white py-4 mt-auto">
    <div class="container text-center">
        <p class="mb-0">2026 - RENI</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
