<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MiniStore') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #ffffff;
            color: #212529;
        }
        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e9ecef;
            box-shadow: none;
        }
        .hero-section {
            background-color: #ffffff;
            padding: 80px 0 60px;
            text-align: center;
        }
        .product-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            transition: transform 0.2s, box-shadow 0.2s;
            background: #fff;
        }
        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-color: #dee2e6;
        }
        .product-img-wrapper {
            position: relative;
            height: 220px;
            overflow: hidden;
            background-color: #f8f9fa;
        }
        .product-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 20px;
        }
        .btn-custom-primary {
            background-color: #0d6efd;
            color: white;
            border-radius: 6px;
            padding: 10px 24px;
            font-weight: 500;
            border: none;
        }
        .btn-custom-primary:hover {
            background-color: #0b5ed7;
            color: white;
        }
        .icon-circle {
            width: 48px;
            height: 48px;
            background-color: #e7f1ff;
            color: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
            margin-left: auto;
            margin-right: auto;
        }
        .section-title {
            font-weight: 600;
            margin-bottom: 40px;
        }
        footer {
            background-color: #f8f9fa;
            color: #6c757d;
            padding: 40px 0;
            border-top: 1px solid #e9ecef;
        }
        footer h5 {
            color: #212529;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1rem;
        }
        footer a {
            color: #6c757d;
            text-decoration: none;
        }
        footer a:hover {
            color: #0d6efd;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-dark" href="#">
                <i class="bi bi-bag-fill text-primary"></i>
                <span>MiniStore</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link text-dark" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary" href="#shop">Shop</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary" href="#">About</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-sm btn-outline-dark">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3 text-dark">
                        Simple & Elegant <span class="text-primary">Shopping</span>
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Discover our curated collection of essential items.
                    </p>
                    <a href="#shop" class="btn btn-custom-primary">Shop Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="icon-circle">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <h5 class="fw-bold">Quality First</h5>
                    <p class="text-secondary small">We ensure best quality.</p>
                </div>
                <div class="col-md-4">
                    <div class="icon-circle">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h5 class="fw-bold">Fast Shipping</h5>
                    <p class="text-secondary small">Delivery within 24 hours.</p>
                </div>
                <div class="col-md-4">
                    <div class="icon-circle">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5 class="fw-bold">Secure Payment</h5>
                    <p class="text-secondary small">100% secure transactions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Grid -->
    <section id="shop" class="py-5 bg-white border-top">
        <div class="container">
            <h2 class="text-center section-title">Latest Products</h2>
            <div class="row g-4">
                @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card h-100">
                        <div class="product-img-wrapper">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 text-secondary">
                                    <i class="bi bi-image fs-3"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-3">
                            <span class="badge bg-light text-dark border mb-2">{{ $product->category->name ?? 'Item' }}</span>
                            <h6 class="fw-bold text-dark text-truncate">{{ $product->name }}</h6>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="fw-bold text-primary">${{ number_format($product->price, 2) }}</span>
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-primary rounded-circle" title="View Details">
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-secondary">No products available.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                <i class="bi bi-bag-fill text-dark"></i>
                <span class="fw-bold text-dark">MiniStore</span>
            </div>
            <div class="d-flex justify-content-center gap-4 mb-4 small">
                <a href="#">Shop</a>
                <a href="#">About</a>
                <a href="#">Contact</a>
                <a href="#">Terms</a>
            </div>
            <p class="small mb-0">&copy; {{ date('Y') }} MiniStore. Simple & Clean.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
