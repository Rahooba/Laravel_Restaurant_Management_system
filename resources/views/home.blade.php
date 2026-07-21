<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Gourmet Haven | Menu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- ✅ Fixed Font Awesome link -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<!-- ✅ Cart Button (Top Right Corner) -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1050;">
    <a href="{{ route('cart.index') }}" class="btn btn-warning position-relative">
        <i class="fas fa-shopping-cart"></i>
        @php
            $cart = session('cart', []);
            $count = collect($cart)->sum('quantity');
        @endphp
        @if($count > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $count }}
            </span>
        @endif
    </a>
</div>

<!-- Hero Section -->
<div class="bg-dark text-white py-5 mb-5" style="background:
linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80') center/cover no-repeat;">
    <div class="container py-5 text-center">
        <h1 class="display-3 fw-bold mb-3">Gourmet Haven</h1>
        <p class="lead mb-0">Savor the finest culinary creations</p>
    </div>
</div>

<!-- Menu Section -->
<div class="container mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-4 position-relative d-inline-block">
            Our Menu
            <span class="position-absolute bottom-0 start-50 translate-middle-x bg-warning" style="height: 3px; width: 100px;"></span>
        </h2>
        <div class="d-flex flex-wrap justify-content-center mb-4">
            @foreach($categories as $category)
            <a href="{{ route('category.filter', $category->id) }}"
               class="btn btn-outline-dark rounded-pill mx-2 my-1 @if(request()->routeIs('category.filter', $category->id)) active bg-warning border-warning text-dark @endif">
               {{ $category->name }}
            </a>
            @endforeach
            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill mx-2 my-1">Show All</a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($meals as $meal)
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 overflow-hidden">
                @if($meal->image)
                <img src="{{ asset('storage/' . $meal->image) }}" class="card-img-top object-fit-cover" style="height: 200px;" alt="{{ $meal->name }}">
                @else
                <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=880&q=80" class="card-img-top object-fit-cover" style="height: 200px;" alt="Default food image">
                @endif

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title fw-bold mb-0">{{ $meal->name }}</h5>
                        <span class="text-warning fw-bold">${{ number_format($meal->price, 2) }}</span>
                    </div>
                    <p class="card-text text-muted mb-3">{{ Str::limit($meal->description, 100) }}</p>
                    <span class="badge bg-warning text-dark">{{ $meal->category->name }}</span>
                </div>

                <div class="card-footer bg-transparent border-top-0">
                    <div class="mt-auto text-end">
                        <a href="{{ route('cart.add', $meal->id) }}" class="btn btn-sm btn-success">
                            Add to Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 bg-white rounded shadow-sm">
            <i class="fas fa-utensils fa-3x mb-3 text-warning"></i>
            <h4 class="mb-2">No meals available for this category</h4>
            <p class="mb-3">Please check back later or browse our full menu</p>
            <a href="{{ route('home') }}" class="btn btn-warning rounded-pill">View Full Menu</a>
        </div>
        @endforelse
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-5 mt-5">
    <div class="container text-center">
        <h3 class="mb-4">Gourmet Haven</h3>
        <p class="mb-4">123 Culinary Street, Foodville<br>Open Tuesday - Sunday, 11am - 10pm</p>
        <div class="mb-4">
            <a href="#" class="text-white mx-3"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-white mx-3"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-white mx-3"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-white mx-3"><i class="fab fa-tripadvisor"></i></a>
        </div>
        <p class="mb-0">&copy; 2023 Gourmet Haven. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
