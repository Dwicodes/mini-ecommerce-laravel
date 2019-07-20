@extends('layouts.app')

@section('title', 'Order Success')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Message -->
            <div class="text-center mb-5">
                <div class="mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                </div>
                <h1 class="display-4 text-success mb-3">Order Placed Successfully!</h1>
                <p class="lead text-muted">Thank you for your order. We have received your order and will process it shortly.</p>
            </div>
            
            <!-- Order Details Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Order Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Order Information</h6>
                            <p class="mb-1"><strong>Order Number:</strong> {{ $order->order_number }}</p>
                            <p class="mb-1"><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                            <p class="mb-1"><strong>Payment Method:</strong> 
                                @if($order->payment_method === 'bank_transfer')
                                    Bank Transfer
                                @elseif($order->payment_method === 'cod')
                                    Cash on Delivery
                                @else
                                    {{ ucfirst($order->payment_method) }}
                                @endif
                            </p>
                            <p class="mb-1"><strong>Status:</strong> 
                                <span class="badge badge-warning">{{ ucfirst($order->status) }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Billing Information</h6>
                            <p class="mb-1"><strong>Name:</strong> {{ $order->billing_first_name }} {{ $order->billing_last_name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $order->billing_email }}</p>
                            <p class="mb-1"><strong>Phone:</strong> {{ $order->billing_phone }}</p>
                            <p class="mb-0"><strong>Address:</strong><br>
                                {{ $order->billing_address }}<br>
                                {{ $order->billing_city }}, {{ $order->billing_postal_code }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i>Order Items</h5>
                </div>
                <div class="card-body">
                    @foreach($order->orderItems as $item)
                    <div class="d-flex align-items-center mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                        <div class="flex-shrink-0">
                            @if($item->product->images && count(json_decode($item->product->images)) > 0)
                                <img src="{{ asset('storage/' . json_decode($item->product->images)[0]) }}" 
                                     alt="{{ $item->product->name }}" class="rounded" width="80" height="80" style="object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 80px; height: 80px;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                            <p class="text-muted mb-1">Quantity: {{ $item->quantity }}</p>
                            <p class="text-muted mb-0">Unit Price: Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-end">
                            <strong>Rp {{ number_format($item->total, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    @endforeach
                    
                    <!-- Order Summary -->
                    <div class="border-top pt-3 mt-3">
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping:</span>
                                    <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                                </div>
                                @if($order->tax_amount > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tax:</span>
                                    <span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
                                </div>
                                @endif
                                <hr>
                                <div class="d-flex justify-content-between fs-5 fw-bold">
                                    <span>Total:</span>
                                    <span class="text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Payment Instructions -->
            @if($order->payment_method === 'bank_transfer')
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-university me-2"></i>Payment Instructions</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Bank Transfer Details:</h6>
                        <p class="mb-2"><strong>Bank Name:</strong> Bank Central Asia (BCA)</p>
                        <p class="mb-2"><strong>Account Number:</strong> 1234567890</p>
                        <p class="mb-2"><strong>Account Name:</strong> E-Commerce Mini Store</p>
                        <p class="mb-3"><strong>Amount to Transfer:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        <p class="mb-0 text-danger"><strong>Important:</strong> Please transfer the exact amount and contact us with your order number after payment.</p>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Next Steps -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>What Happens Next?</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <span class="badge bg-primary rounded-pill">1</span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Order Confirmation</h6>
                                    <p class="text-muted mb-0">We'll send you an email confirmation with your order details.</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <span class="badge bg-primary rounded-pill">2</span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Payment Processing</h6>
                                    <p class="text-muted mb-0">
                                        @if($order->payment_method === 'bank_transfer')
                                            Transfer the payment using the bank details provided above.
                                        @else
                                            Our team will confirm your COD order shortly.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <span class="badge bg-primary rounded-pill">3</span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Order Processing</h6>
                                    <p class="text-muted mb-0">Once payment is confirmed, we'll start preparing your order.</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <span class="badge bg-primary rounded-pill">4</span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Shipping & Delivery</h6>
                                    <p class="text-muted mb-0">Your order will be shipped and delivered to your address.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="row">
                <div class="col-md-6">
                    <a href="{{ route('invoice.download', $order) }}" class="btn btn-outline-primary btn-lg w-100 mb-3">
                        <i class="fas fa-download me-2"></i>Download Invoice
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg w-100 mb-3">
                        <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="text-center mt-4">
                <p class="text-muted">
                    Questions about your order? 
                    <a href="mailto:support@ecommerce.com">Contact us</a> or call 
                    <a href="tel:+6281234567890">+62 812-3456-7890</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
