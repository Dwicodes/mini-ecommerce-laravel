@extends('adminlte::page')

@section('title', 'Orders')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-shopping-cart"></i> Orders Management</h1>
        <div>
            <a href="{{ route('admin.orders.export') }}" class="btn btn-success">
                <i class="fas fa-download"></i> Export Orders
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Orders</h3>
        
        <!-- Search and Filter -->
        <div class="card-tools">
            <form method="GET" class="d-flex">
                <div class="input-group input-group-sm mr-2" style="width: 200px;">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search orders..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-default" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <select name="status" class="form-control form-control-sm mr-2" style="width: 120px;" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                
                <select name="payment_status" class="form-control form-control-sm mr-2" style="width: 130px;" onchange="this.form.submit()">
                    <option value="">All Payments</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
                
                @if(request()->hasAny(['search', 'status', 'payment_status']))
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                @endif
            </form>
        </div>
    </div>
    
    <div class="card-body table-responsive p-0">
        @if($orders->count() > 0)
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>
                        <strong>{{ $order->order_number }}</strong>
                        <br><small class="text-muted">{{ $order->payment_method }}</small>
                    </td>
                    <td>
                        <div>
                            <strong>{{ $order->billing_first_name }} {{ $order->billing_last_name }}</strong>
                            <br><small class="text-muted">{{ $order->billing_email }}</small>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-info">{{ $order->order_items_count ?? $order->orderItems->count() }} items</span>
                    </td>
                    <td>
                        <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </td>
                    <td>
                        @php
                            $statusClasses = [
                                'pending' => 'warning',
                                'processing' => 'primary',
                                'shipped' => 'info',
                                'delivered' => 'success',
                                'cancelled' => 'danger'
                            ];
                            $statusClass = $statusClasses[$order->status] ?? 'secondary';
                        @endphp
                        <span class="badge badge-{{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td>
                        @php
                            $paymentClasses = [
                                'pending' => 'warning',
                                'paid' => 'success',
                                'failed' => 'danger'
                            ];
                            $paymentClass = $paymentClasses[$order->payment_status] ?? 'secondary';
                        @endphp
                        <span class="badge badge-{{ $paymentClass }}">{{ ucfirst($order->payment_status) }}</span>
                    </td>
                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.orders.show', $order) }}" 
                               class="btn btn-sm btn-info" title="View Order">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            <!-- Quick Status Update -->
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" 
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Update Status">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <div class="dropdown-menu">
                                    @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                                        @if($status !== $order->status)
                                        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button type="submit" class="dropdown-item">
                                                {{ ucfirst($status) }}
                                            </button>
                                        </form>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            
                            <a href="{{ route('admin.orders.invoice', $order) }}" 
                               class="btn btn-sm btn-success" title="Download Invoice" target="_blank">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="text-center py-4">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No orders found</h5>
            <p class="text-muted">
                @if(request()->hasAny(['search', 'status', 'payment_status']))
                    No orders match your search criteria.
                @else
                    No orders have been placed yet.
                @endif
            </p>
        </div>
        @endif
    </div>
    
    @if($orders->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} results
            </div>
            {{ $orders->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>

<!-- Order Stats Cards -->
<div class="row mt-4">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['pending'] ?? 0 }}</h3>
                <p>Pending Orders</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $stats['processing'] ?? 0 }}</h3>
                <p>Processing Orders</p>
            </div>
            <div class="icon">
                <i class="fas fa-cogs"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['shipped'] ?? 0 }}</h3>
                <p>Shipped Orders</p>
            </div>
            <div class="icon">
                <i class="fas fa-shipping-fast"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['delivered'] ?? 0 }}</h3>
                <p>Delivered Orders</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>
</div>
@stop
