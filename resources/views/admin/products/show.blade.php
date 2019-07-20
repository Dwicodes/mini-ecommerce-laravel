@extends('adminlte::page')

@section('title', 'Product Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-box"></i> Product Details</h1>
        <div>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Product
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <!-- Product Information -->
    <div class="col-md-8">
        <!-- Basic Info -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $product->name }}</h3>
                <div class="card-tools">
                    @if($product->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Inactive</span>
                    @endif
                    
                    @if($product->is_featured)
                        <span class="badge badge-warning">Featured</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Category:</strong> {{ $product->category->name }}</p>
                        <p><strong>SKU:</strong> {{ $product->sku ?? 'N/A' }}</p>
                        <p><strong>Weight:</strong> {{ $product->weight ? $product->weight . ' kg' : 'N/A' }}</p>
                        <p><strong>Views:</strong> {{ number_format($product->views ?? 0) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Created:</strong> {{ $product->created_at->format('M d, Y H:i') }}</p>
                        <p><strong>Updated:</strong> {{ $product->updated_at->format('M d, Y H:i') }}</p>
                        <p><strong>Slug:</strong> {{ $product->slug }}</p>
                    </div>
                </div>
                
                @if($product->short_description)
                <div class="mt-3">
                    <h5>Short Description</h5>
                    <p class="text-muted">{{ $product->short_description }}</p>
                </div>
                @endif
                
                <div class="mt-3">
                    <h5>Description</h5>
                    <div>{!! nl2br(e($product->description)) !!}</div>
                </div>
            </div>
        </div>
        
        <!-- Product Images -->
        @if($product->images)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Product Images</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach(json_decode($product->images) as $image)
                    <div class="col-md-3 mb-3">
                        <a href="{{ asset('storage/' . $image) }}" data-toggle="lightbox" data-gallery="product-gallery">
                            <img src="{{ asset('storage/' . $image) }}" class="img-fluid img-thumbnail" 
                                 style="height: 150px; object-fit: cover; width: 100%;">
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Pricing & Stock -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pricing & Stock</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-primary"><i class="fas fa-tag"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Regular Price</span>
                                <span class="info-box-number">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    @if($product->sale_price)
                    <div class="col-12">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-success"><i class="fas fa-percentage"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Sale Price</span>
                                <span class="info-box-number">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                <span class="text-muted">
                                    {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% off
                                </span>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="col-12">
                        <div class="info-box bg-light">
                            <span class="info-box-icon {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                <i class="fas fa-boxes"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Stock</span>
                                <span class="info-box-number">{{ number_format($product->stock) }}</span>
                                @if($product->stock <= 5)
                                    <span class="text-danger">Low Stock!</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-edit"></i> Edit Product
                    </a>
                    
                    <a href="{{ route('products.show', $product->slug) }}" class="btn btn-info btn-block" target="_blank">
                        <i class="fas fa-external-link-alt"></i> View on Frontend
                    </a>
                    
                    @if($product->is_active)
                        <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-secondary btn-block">
                                <i class="fas fa-eye-slash"></i> Deactivate
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-eye"></i> Activate
                            </button>
                        </form>
                    @endif
                    
                    <button type="button" class="btn btn-danger btn-block" 
                            onclick="confirmDelete({{ $product->id }}, '{{ $product->name }}')">
                        <i class="fas fa-trash"></i> Delete Product
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Product Stats -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Statistics</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 text-center">
                        <div class="text-primary">
                            <h4>{{ $product->views ?? 0 }}</h4>
                            <small>Views</small>
                        </div>
                    </div>
                    <div class="col-6 text-center">
                        <div class="text-success">
                            <h4>{{ $product->orders ?? 0 }}</h4>
                            <small>Orders</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the product <strong id="productName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Product</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.3.0/ekko-lightbox.css">
@stop

@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.3.0/ekko-lightbox.min.js"></script>
<script>
// Lightbox for images
$(document).on('click', '[data-toggle="lightbox"]', function(event) {
    event.preventDefault();
    $(this).ekkoLightbox();
});

function confirmDelete(productId, productName) {
    document.getElementById('productName').textContent = productName;
    document.getElementById('deleteForm').action = '/admin/products/' + productId;
    $('#deleteModal').modal('show');
}
</script>
@stop
