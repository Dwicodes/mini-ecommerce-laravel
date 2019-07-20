@extends('frontend.layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item"><a href="{{ route('category.products', $product->category->slug) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Images -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body p-0">
                    @if($product->images && count($product->images) > 0)
                        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($product->images as $index => $image)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ $image }}" class="d-block w-100" alt="{{ $product->name }}" 
                                         style="height: 400px; object-fit: cover;">
                                </div>
                                @endforeach
                            </div>
                            @if(count($product->images) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            @endif
                        </div>
                        
                        @if(count($product->images) > 1)
                        <div class="p-3">
                            <div class="row g-2">
                                @foreach($product->images as $index => $image)
                                <div class="col-3">
                                    <img src="{{ $image }}" class="img-thumbnail w-100 cursor-pointer thumbnail-img" 
                                         data-bs-target="#productCarousel" data-bs-slide-to="{{ $index }}"
                                         style="height: 80px; object-fit: cover;">
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @else
                        <img src="https://via.placeholder.com/600x400/f8f9fa/6c757d?text=No+Image" 
                             class="d-block w-100" alt="{{ $product->name }}" 
                             style="height: 400px; object-fit: cover;">
                    @endif
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-6">
            <div class="product-details">
                <!-- Category -->
                <span class="badge bg-primary mb-2">{{ $product->category->name }}</span>
                
                <!-- Product Name -->
                <h1 class="h2 fw-bold mb-3">{{ $product->name }}</h1>
                
                <!-- Price -->
                <div class="mb-3">
                    @if($product->sale_price)
                        <span class="h3 price fw-bold">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                        <span class="h5 price-old text-decoration-line-through text-muted ms-2">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        <span class="badge bg-danger ms-2">{{ $product->discount_percentage }}% OFF</span>
                    @else
                        <span class="h3 price fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @endif
                </div>

                <!-- Stock Status -->
                <div class="mb-3">
                    @if($product->stock > 0)
                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>In Stock ({{ $product->stock }} available)</span>
                    @else
                        <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Out of Stock</span>
                    @endif
                </div>

                <!-- Short Description -->
                @if($product->short_description)
                <div class="mb-4">
                    <p class="lead">{{ $product->short_description }}</p>
                </div>
                @endif

                <!-- Product Attributes -->
                @if($product->attributes)
                <div class="mb-4">
                    @foreach($product->attributes as $attributeName => $attributeValues)
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ ucfirst($attributeName) }}:</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($attributeValues as $value)
                            <button type="button" class="btn btn-outline-secondary btn-sm attribute-btn" 
                                    data-attribute="{{ $attributeName }}" data-value="{{ $value }}">
                                {{ $value }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <!-- Add to Cart Form -->
                @auth
                <form id="add-to-cart-form" action="{{ route('cart.add') }}" method="POST" class="mb-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="product_options" id="product-options" value="{}">
                    
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="quantity" class="form-label fw-bold">Quantity:</label>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" id="decrease-qty">-</button>
                                <input type="number" class="form-control text-center" id="quantity" name="quantity" 
                                       value="1" min="1" max="{{ $product->stock }}">
                                <button type="button" class="btn btn-outline-secondary" id="increase-qty">+</button>
                            </div>
                        </div>
                        <div class="col-md-8">
                            @if($product->stock > 0)
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                            @else
                                <button type="button" class="btn btn-secondary btn-lg w-100" disabled>
                                    <i class="fas fa-times me-2"></i>Out of Stock
                                </button>
                            @endif
                        </div>
                    </div>
                </form>
                @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Please <a href="{{ route('login') }}">login</a> to add products to cart.
                </div>
                @endauth

                <!-- Product Info -->
                <div class="product-info">
                    <ul class="list-unstyled">
                        <li><strong>SKU:</strong> {{ $product->sku }}</li>
                        @if($product->weight)
                        <li><strong>Weight:</strong> {{ $product->weight }} kg</li>
                        @endif
                        <li><strong>Category:</strong> {{ $product->category->name }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Description -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>Product Description</h4>
                </div>
                <div class="card-body">
                    <div class="product-description">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="fw-bold mb-4">Related Products</h3>
            <div class="row g-4">
                @foreach($relatedProducts as $relatedProduct)
                <div class="col-md-6 col-lg-3">
                    <div class="card product-card h-100">
                        @if($relatedProduct->sale_price)
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge-sale">{{ $relatedProduct->discount_percentage }}% OFF</span>
                            </div>
                        @endif
                        <img src="{{ $relatedProduct->main_image }}" class="card-img-top" 
                             alt="{{ $relatedProduct->name }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">{{ $relatedProduct->name }}</h6>
                            <p class="card-text text-muted small flex-grow-1">
                                {{ Str::limit($relatedProduct->short_description, 60) }}
                            </p>
                            <div class="mb-2">
                                @if($relatedProduct->sale_price)
                                    <span class="price h6">Rp {{ number_format($relatedProduct->sale_price, 0, ',', '.') }}</span>
                                    <span class="price-old ms-2 small">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="price h6">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <a href="{{ route('products.detail', $relatedProduct->slug) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.thumbnail-img {
    cursor: pointer;
    transition: all 0.3s ease;
}

.thumbnail-img:hover {
    opacity: 0.8;
    border-color: var(--primary-color) !important;
}

.attribute-btn.active {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.product-description {
    line-height: 1.8;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let selectedAttributes = {};
    
    // Handle quantity buttons
    $('#increase-qty').click(function() {
        let qty = parseInt($('#quantity').val());
        let max = parseInt($('#quantity').attr('max'));
        if (qty < max) {
            $('#quantity').val(qty + 1);
        }
    });
    
    $('#decrease-qty').click(function() {
        let qty = parseInt($('#quantity').val());
        if (qty > 1) {
            $('#quantity').val(qty - 1);
        }
    });
    
    // Handle attribute selection
    $('.attribute-btn').click(function() {
        let attribute = $(this).data('attribute');
        let value = $(this).data('value');
        
        // Remove active class from siblings
        $(this).siblings('.attribute-btn').removeClass('active');
        $(this).addClass('active');
        
        // Update selected attributes
        selectedAttributes[attribute] = value;
        $('#product-options').val(JSON.stringify(selectedAttributes));
    });
    
    // Handle add to cart form
    $('#add-to-cart-form').on('submit', function(e) {
        e.preventDefault();
        
        let $button = $(this).find('button[type="submit"]');
        let originalHtml = $button.html();
        
        // Show loading state
        $button.html('<i class="fas fa-spinner fa-spin me-2"></i>Adding to Cart...').prop('disabled', true);
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                updateCartCount();
                showToast('success', 'Product added to cart successfully!');
                $button.html(originalHtml).prop('disabled', false);
            },
            error: function(xhr) {
                let message = 'Failed to add product to cart!';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                showToast('error', message);
                $button.html(originalHtml).prop('disabled', false);
            }
        });
    });
    
    function showToast(type, message) {
        let toastClass = type === 'success' ? 'alert-success' : 'alert-danger';
        let icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        $(`<div class="alert ${toastClass} alert-dismissible fade show position-fixed" style="top: 100px; right: 20px; z-index: 9999; min-width: 300px;">
            <i class="fas ${icon} me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
           </div>`)
            .appendTo('body')
            .delay(3000)
            .fadeOut();
    }
});
</script>
@endpush
