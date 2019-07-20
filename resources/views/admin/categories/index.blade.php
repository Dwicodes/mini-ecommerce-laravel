@extends('adminlte::page')

@section('title', 'Categories')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-tags"></i> Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Category
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manage Categories</h3>
        
        <!-- Search and Filter -->
        <div class="card-tools">
            <form method="GET" class="d-flex">
                <div class="input-group input-group-sm mr-2" style="width: 200px;">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search categories..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-default" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <select name="status" class="form-control form-control-sm mr-2" style="width: 120px;" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                @endif
            </form>
        </div>
    </div>
    
    <div class="card-body table-responsive p-0">
        @if($categories->count() > 0)
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td>
                        @if($category->image)
                            <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" 
                                 class="img-circle elevation-2" width="40" height="40" style="object-fit: cover;">
                        @else
                            <div class="bg-secondary img-circle d-flex align-items-center justify-content-center" 
                                 style="width: 40px; height: 40px;">
                                <i class="fas fa-image text-white"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div>
                            <strong>{{ $category->name }}</strong>
                            @if($category->description)
                                <br><small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-info">{{ $category->products_count }} products</span>
                    </td>
                    <td>
                        @if($category->is_active)
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </td>
                    <td>{{ $category->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.categories.show', $category) }}" 
                               class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.categories.edit', $category) }}" 
                               class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <!-- Toggle Status -->
                            <form action="{{ route('admin.categories.toggle-status', $category) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $category->is_active ? 'btn-secondary' : 'btn-success' }}" 
                                        title="{{ $category->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas {{ $category->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                </button>
                            </form>
                            
                            <button type="button" class="btn btn-sm btn-danger" 
                                    onclick="confirmDelete({{ $category->id }}, '{{ $category->name }}', {{ $category->products_count }})"
                                    title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="text-center py-4">
            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No categories found</h5>
            <p class="text-muted">
                @if(request()->hasAny(['search', 'status']))
                    No categories match your search criteria.
                @else
                    Start by creating your first category.
                @endif
            </p>
            @if(!request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Category
                </a>
            @endif
        </div>
        @endif
    </div>
    
    @if($categories->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} results
            </div>
            {{ $categories->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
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
                <div id="productsWarning" class="alert alert-warning" style="display: none;">
                    <i class="fas fa-exclamation-triangle"></i>
                    This category has <strong id="productsCount"></strong> products. You cannot delete it until all products are moved or deleted.
                </div>
                <p class="text-danger" id="deleteWarning">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="deleteButton">Delete Category</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
function confirmDelete(categoryId, categoryName, productsCount) {
    document.getElementById('categoryName').textContent = categoryName;
    document.getElementById('deleteForm').action = '/admin/categories/' + categoryId;
    
    if (productsCount > 0) {
        document.getElementById('productsCount').textContent = productsCount;
        document.getElementById('productsWarning').style.display = 'block';
        document.getElementById('deleteWarning').style.display = 'none';
        document.getElementById('deleteButton').disabled = true;
        document.getElementById('deleteButton').textContent = 'Cannot Delete';
        document.getElementById('deleteButton').classList.remove('btn-danger');
        document.getElementById('deleteButton').classList.add('btn-secondary');
    } else {
        document.getElementById('productsWarning').style.display = 'none';
        document.getElementById('deleteWarning').style.display = 'block';
        document.getElementById('deleteButton').disabled = false;
        document.getElementById('deleteButton').textContent = 'Delete Category';
        document.getElementById('deleteButton').classList.remove('btn-secondary');
        document.getElementById('deleteButton').classList.add('btn-danger');
    }
    
    $('#deleteModal').modal('show');
}
</script>
@stop
