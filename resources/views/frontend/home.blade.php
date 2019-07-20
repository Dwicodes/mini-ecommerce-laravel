@extends('frontend.layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Welcome to Our E-Commerce Store</h1>
                <p class="lead mb-4">Discover amazing products with great deals and fast shipping. Your satisfaction is our priority.</p>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Shop Now
                </a>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/600x400/667eea/ffffff?text=E-Commerce" 
                     class="img-fluid rounded" alt="Hero Image">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold">Shop by Category</h2>
                <p class="text-muted">Browse our wide range of product categories</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('category.products', $category->slug) }}" class="text-decoration-none">
                    <div class="category-card">
                        <i class="fas fa-box fa-3x mb-3 text-primary"></i>
                        <h5 class="fw-bold">{{ $category->name }}</h5>
                        <p class="text-muted">{{ $category->products_count }} Products</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold">Featured Products</h2>
                <p class="text-muted">Handpicked products just for you</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
            <div class="col-md-6 col-lg-3">
                <div class="card product-card h-100">
                    @if($product->sale_price)
                        <div class="position-absolute top-0 start-0 m-2">
                            <span class="badge-sale">{{ $product->discount_percentage }}% OFF</span>
                        </div>
                    @endif
                    <img src="{{ $product->main_image }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">{{ $product->name }}</h6>
                        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->short_description, 80) }}</p>
                        <div class="mb-2">
                            @if($product->sale_price)
                                <span class="price h6">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                <span class="price-old ms-2">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @else
                                <span class="price h6">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.detail', $product->slug) }}" class="btn btn-outline-primary btn-sm flex-grow-1">
                                <i class="fas fa-eye me-1"></i>View
                            </a>
                            @auth
                                <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus"></i>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Products -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold">Latest Products</h2>
                <p class="text-muted">Check out our newest arrivals</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($latestProducts as $product)
            <div class="col-md-6 col-lg-3">
                <div class="card product-card h-100">
                    @if($product->sale_price)
                        <div class="position-absolute top-0 start-0 m-2">
                            <span class="badge-sale">{{ $product->discount_percentage }}% OFF</span>
                        </div>
                    @endif
                    <img src="{{ $product->main_image }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">{{ $product->name }}</h6>
                        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->short_description, 80) }}</p>
                        <div class="mb-2">
                            @if($product->sale_price)
                                <span class="price h6">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                <span class="price-old ms-2">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @else
                                <span class="price h6">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.detail', $product->slug) }}" class="btn btn-outline-primary btn-sm flex-grow-1">
                                <i class="fas fa-eye me-1"></i>View
                            </a>
                            @auth
                                <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus"></i>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-arrow-right me-2"></i>View All Products
            </a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h3 class="fw-bold mb-3">Stay Updated</h3>
                <p class="text-muted mb-4">Subscribe to our newsletter for the latest deals and new arrivals</p>
                <form class="d-flex gap-2">
                    <input type="email" class="form-control" placeholder="Enter your email">
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Handle add to cart forms
    $('.add-to-cart-form').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                updateCartCount();
                // Show success message or toast
                $('<div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 100px; right: 20px; z-index: 9999;"><i class="fas fa-check-circle me-2"></i>Product added to cart!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>')
                    .appendTo('body')
                    .delay(3000)
                    .fadeOut();
            },
            error: function(xhr) {
                // Show error message
                $('<div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 100px; right: 20px; z-index: 9999;"><i class="fas fa-exclamation-circle me-2"></i>Failed to add product to cart!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>')
                    .appendTo('body')
                    .delay(3000)
                    .fadeOut();
            }
        });
    });
});
</script>
@endpush
