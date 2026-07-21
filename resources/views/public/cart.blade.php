<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart | Gourmet Haven</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body { background-color: #f9fafb; color: #1f2937; }
        .cart-item { transition: box-shadow .18s ease; }
        .cart-item:hover { box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
        .product-thumb {
            width: 84px; height: 84px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .initials {
            width: 84px; height: 84px;
            border-radius: 8px;
            display:flex; align-items:center; justify-content:center;
            font-weight:600; font-size:22px;
            color:#fff;
            background:linear-gradient(135deg,#ffaf00,#ff6a00);
        }
        .price { font-weight:700; color:#111827; }
        .muted-sm { font-size: .9rem; color: #6b7280; }
        .badge-qty { min-width: 36px; }
        @media (min-width: 992px) {
            .summary-sticky { position: sticky; top: 100px; }
        }
    </style>
</head>
<body>

<div class="container my-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Your Cart</h2>
            <small class="text-muted">Items in cart:
                @php $itemCount = collect($cart ?? [])->sum('quantity'); @endphp
                <span class="fw-semibold">{{ $itemCount }}</span>
            </small>
        </div>
        <div>
            <a href="{{ route('home') }}" class="btn btn-outline-dark me-2">
                <i class="fa fa-arrow-left me-1"></i> Continue Shopping
            </a>
            <a href="{{ route('cart.clear') }}" id="clear-cart" class="btn btn-outline-secondary">
                <i class="fa fa-trash me-1"></i> Clear Cart
            </a>
        </div>
    </div>

    <!-- Flash messages -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('del'))
        <div class="alert alert-danger">{{ session('del') }}</div>
    @endif

    <div class="row g-4">
        @if(count($cart) > 0)
            <!-- Items -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-3">
                    <div class="mb-3">
                        <small class="text-muted">Cart Items</small>
                    </div>

                    @php $total = 0; @endphp

                    @foreach($cart as $id => $item)
                        @php
                            $subtotal = $item['quantity'] * $item['price'];
                            $total += $subtotal;
                        @endphp

                        <div class="d-flex align-items-center gap-3 p-3 mb-3 bg-white rounded cart-item">
                            @if(isset($item['image']) && $item['image'])
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="product-thumb">
                            @else
                                <div class="initials">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($item['name'],0,1)) }}
                                </div>
                            @endif

                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="mb-1" style="font-size:1rem;">{{ $item['name'] }}</h5>
                                        <div class="muted-sm">Unit Price: <span class="price">${{ number_format($item['price'],2) }}</span></div>
                                    </div>
                                    <div class="text-end">
                                        <div class="mb-2"><span class="badge bg-warning text-dark badge-qty">{{ $item['quantity'] }} ×</span></div>
                                        <div class="fw-bold price">${{ number_format($subtotal,2) }}</div>
                                    </div>
                                </div>

                                <div class="mt-3 d-flex gap-2">
                                    <a href="{{ route('cart.add', $id) }}" class="btn btn-sm btn-warning text-dark">
                                        <i class="fa fa-plus me-1"></i> Add More
                                    </a>
                                    <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-outline-danger btn-remove">
                                        <i class="fa fa-trash me-1"></i> Remove
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light">
                            <div>
                                <div class="muted-sm">Subtotal</div>
                                <div class="fw-bold">${{ number_format($total,2) }}</div>
                            </div>
                            <div class="text-end">
                                <small class="muted-sm">Items: {{ $itemCount }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-lg-4">
                <div class="card shadow-sm summary-sticky p-4">
                    <h5 class="mb-3">Order Summary</h5>

                    <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Subtotal</span>
                            <strong>${{ number_format($total,2) }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Shipping</span>
                            <span class="text-success">Free</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Taxes</span>
                            <strong>$0.00</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Total</span>
                            <strong class="h5">${{ number_format($total,2) }}</strong>
                        </li>
                    </ul>

                    <div class="d-grid gap-2">
                        <a href="#" class="btn btn-warning btn-lg fw-bold text-dark">Checkout Now</a>
                        <a href="{{ route('home') }}" class="btn btn-outline-dark">Continue Shopping</a>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty cart -->
            <div class="col-12">
                <div class="card border-0 shadow-sm p-5 text-center">
                    <div class="mb-3">
                        <i class="fa fa-shopping-cart fa-3x text-muted"></i>
                    </div>
                    <h4 class="mb-2">Your cart is empty</h4>
                    <p class="text-muted mb-4">Add meals to your cart from the menu.</p>
                    <a href="{{ route('home') }}" class="btn btn-lg btn-warning text-dark">Go to Menu</a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('clear-cart')?.addEventListener('click', function(e){
        if(!confirm('Are you sure you want to clear the cart?')) {
            e.preventDefault();
        }
    });
    document.querySelectorAll('.btn-remove').forEach(function(btn){
        btn.addEventListener('click', function(e){
            if(!confirm('Remove this item from cart?')) {
                e.preventDefault();
            }
        });
    });
</script>
</body>
</html>
