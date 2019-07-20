@extends('frontend.layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2"></i>Shopping Cart</h2>
            
            @if($cartItems->count() > 0)
                <div class="row">
                    <!-- Cart Items -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                @foreach($cartItems as $item)
                                <div class="row align-items-center py-3 border-bottom">
                                    <!-- Product Image -->
                                    <div class="col-md-2">
                                        <img src="{{ $item->product->main_image }}" 
                                             alt="{{ $item->product->name }}"
                                             class="img-fluid rounded" style="height: 80px; object-fit: cover;">
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="col-md-4">
                                        <h6 class="mb-1">
                                            <a href="{{ route('products.detail', $item->product->slug) }}" 
                                               class="text-decoration-none">
                                                {{ $item->product->name }}
                                            </a>
                                        </h6>
                                        <small class="text-muted">{{ $item->product->category->name }}</small>
                                        
                                        @if($item->product_options && count($item->product_options) > 0)
                                        <div class="mt-1">
                                            @foreach($item->product_options as $key => $value)
                                                <small class="badge bg-light text-dark">{{ ucfirst($key) }}: {{ $value }}</small>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Price -->
                                    <div class="col-md-2 text-center">
                                        <span class="fw-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                    </div>
                                    
                                    <!-- Quantity -->
                                    <div class="col-md-2">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="update-cart-form">
                                            @csrf
                                            @method('PATCH')
                                            <div class="input-group input-group-sm">
                                                <button type="button" class="btn btn-outline-secondary decrease-btn">-</button>
                                                <input type="number" class="form-control text-center quantity-input" 
                                                       name="quantity" value="{{ $item->quantity }}" 
                                                       min="1" max="{{ $item->product->stock }}">
                                                <button type="button" class="btn btn-outline-secondary increase-btn">+</button>
                                            </div>
                                        </form>
                                    </div>
                                    
                                    <!-- Total & Actions -->
                                    <div class="col-md-2 text-end">
                                        <div class="fw-bold mb-2">
                                            Rp {{ number_format($item->total, 0, ',', '.') }}
                                        </div>
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('Remove this item from cart?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @endforeach
                                
                                <!-- Cart Actions -->
                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                                        </a>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" 
                                                    onclick="return confirm('Clear entire cart?')">
                                                <i class="fas fa-trash me-2"></i>Clear Cart
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cart Summary -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Order Summary</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tax (11%):</span>
                                    <span>Rp {{ number_format($total * 0.11, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping:</span>
                                    <span>Rp {{ number_format(15000, 0, ',', '.') }}</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="fw-bold">Total:</span>
                                    <span class="fw-bold h5">Rp {{ number_format($total + ($total * 0.11) + 15000, 0, ',', '.') }}</span>
                                </div>
                                
                                <div class="d-grid">
                                    <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg">
                                        <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                                    </a>
                                </div>
                                
                                <!-- Additional Info -->
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-shield-alt me-1"></i>Secure checkout<br>
                                        <i class="fas fa-truck me-1"></i>Free shipping on orders over Rp 100,000<br>
                                        <i class="fas fa-undo me-1"></i>30-day return policy
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Coupon Code -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-tag me-2"></i>Coupon Code</h6>
                            </div>
                            <div class="card-body">
                                <form>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Enter coupon code">
                                        <button type="submit" class="btn btn-outline-primary">Apply</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                    <h3>Your cart is empty</h3>
                    <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Handle quantity increase/decrease buttons
    $('.increase-btn').click(function() {
        let $input = $(this).siblings('.quantity-input');
        let currentVal = parseInt($input.val());
        let maxVal = parseInt($input.attr('max'));
        
        if (currentVal < maxVal) {
            $input.val(currentVal + 1);
            updateCartItem($(this).closest('.update-cart-form'));
        }
    });
    
    $('.decrease-btn').click(function() {
        let $input = $(this).siblings('.quantity-input');
        let currentVal = parseInt($input.val());
        
        if (currentVal > 1) {
            $input.val(currentVal - 1);
            updateCartItem($(this).closest('.update-cart-form'));
        }
    });
    
    // Handle quantity input change
    $('.quantity-input').change(function() {
        updateCartItem($(this).closest('.update-cart-form'));
    });
    
    function updateCartItem($form) {
        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            success: function(response) {
                location.reload(); // Reload to update totals
            },
            error: function(xhr) {
                let message = 'Failed to update cart item!';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                showToast('error', message);
            }
        });
    }
    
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
