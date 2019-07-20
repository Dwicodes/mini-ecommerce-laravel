@extends('adminlte::page')

@section('title', 'Category Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-tag"></i> Category Details</h1>
        <div>
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Category
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Categories
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <!-- Category Information -->
    <div class="col-md-8">
        <!-- Basic Info -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $category->name }}</h3>
                <div class="card-tools">
                    @if($category->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Inactive</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> {{ $category->name }}</p>
                        <p><strong>Slug:</strong> {{ $category->slug }}</p>
                        <p><strong>Products:</strong> {{ $category->products_count }} items</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Created:</strong> {{ $category->created_at->format('M d, Y H:i') }}</p>
                        <p><strong>Updated:</strong> {{ $category->updated_at->format('M d, Y H:i') }}</p>
                        <p><strong>Status:</strong> 
                            @if($category->is_active)
                                <span class="text-success">Active</span>
                            @else
                                <span class="text-danger">Inactive</span>
                            @endif
                        </p>
                    </div>
                </div>
                
                @if($category->description)
                <div class="mt-3">
                    <h5>Description</h5>
                    <p class="text-muted">{{ $category->description }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Recent Products -->
        @if($recentProducts->count() > 0)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Products ({{ $recentProducts->count() }}/{{ $category->products_count }})</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.products.index', ['category' => $category->id]) }}" class="btn btn-sm btn-primary">
                        View All Products
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentProducts as $product)
                        <tr>
                            <td>
                                @if($product->images && count(json_decode($product->images)) > 0)
                                    <img src="{{ asset('storage/' . json_decode($product->images)[0]) }}" 
                                         alt="{{ $product->name }}" class="img-circle elevation-2" 
                                         width="40" height="40" style="object-fit: cover;">
                                @else
                                    <div class="bg-secondary img-circle d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fas fa-image text-white"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    <br><small class="text-muted">{{ $product->sku }}</small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    @if($product->sale_price)
                                        <span class="text-success">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                        <br><small class="text-muted"><s>Rp {{ number_format($product->price, 0, ',', '.') }}</s></small>
                                    @else
                                        <span>Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $product->stock > 0 ? 'badge-success' : 'badge-danger' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                @if($product->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.products.show', $product) }}" 
                                   class="btn btn-sm btn-info" title="View Product">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $product) }}" 
                                   class="btn btn-sm btn-warning" title="Edit Product">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Products Yet</h5>
                <p class="text-muted">This category doesn't have any products yet.</p>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add First Product
                </a>
            </div>
        </div>
        @endif
    </div>
    
    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Category Image -->
        @if($category->image)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Category Image</h3>
            </div>
            <div class="card-body text-center">
                <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" 
                     class="img-fluid img-thumbnail" style="max-height: 300px; width: 100%; object-fit: cover;">
            </div>
        </div>
        @endif
        
        <!-- Category Stats -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Statistics</h3>
            </div>
            <div class="card-body">
                <div class="info-box bg-light mb-3">
                    <span class="info-box-icon bg-primary"><i class="fas fa-box"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Products</span>
                        <span class="info-box-number">{{ $category->products_count }}</span>
                    </div>
                </div>
                
                @php
                    $activeProducts = $category->products()->where('is_active', true)->count();
                    $inactiveProducts = $category->products_count - $activeProducts;
                @endphp
                
                <div class="row">
                    <div class="col-6 text-center">
                        <div class="text-success">
                            <h4>{{ $activeProducts }}</h4>
                            <small>Active</small>
                        </div>
                    </div>
                    <div class="col-6 text-center">
                        <div class="text-danger">
                            <h4>{{ $inactiveProducts }}</h4>
                            <small>Inactive</small>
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
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-edit"></i> Edit Category
                    </a>
                    
                    <a href="{{ route('admin.products.create') }}?category={{ $category->id }}" class="btn btn-success btn-block">
                        <i class="fas fa-plus"></i> Add Product
                    </a>
                    
                    <a href="{{ route('admin.products.index', ['category' => $category->id]) }}" class="btn btn-info btn-block">
                        <i class="fas fa-list"></i> View All Products
                    </a>
                    
                    @if($category->is_active)
                        <form action="{{ route('admin.categories.toggle-status', $category) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-secondary btn-block">
                                <i class="fas fa-eye-slash"></i> Deactivate
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.categories.toggle-status', $category) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-eye"></i> Activate
                            </button>
                        </form>
                    @endif
                    
                    @if($category->products_count == 0)
                        <button type="button" class="btn btn-danger btn-block" 
                                onclick="confirmDelete('{{ $category->name }}', {{ $category->id }})">
                            <i class="fas fa-trash"></i> Delete Category
                        </button>
                    @else
                        <button type="button" class="btn btn-danger btn-block" disabled title="Cannot delete category with products">
                            <i class="fas fa-trash"></i> Delete Category
                        </button>
                        <small class="text-muted">Remove all products first to delete this category.</small>
                    @endif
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
                <p>Are you sure you want to delete the category <strong id="categoryName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Category</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
function confirmDelete(categoryName, categoryId) {
    document.getElementById('categoryName').textContent = categoryName;
    document.getElementById('deleteForm').action = '/admin/categories/' + categoryId;
    $('#deleteModal').modal('show');
}
</script>
@stop
