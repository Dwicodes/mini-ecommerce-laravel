@extends('adminlte::page')

@section('title', 'Edit Category')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-edit"></i> Edit Category: {{ $category->name }}</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Categories
        </a>
    </div>
@stop

@section('content')
<form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="row">
        <!-- Basic Information -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Category Information</h3>
                </div>
                <div class="card-body">
                    <!-- Category Name -->
                    <div class="form-group">
                        <label for="name">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $category->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Description -->
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" 
                                  placeholder="Brief description of the category...">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Current Image -->
            @if($category->image)
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Current Image</h3>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" 
                         class="img-fluid img-thumbnail mb-2" style="max-height: 200px; width: 100%; object-fit: cover;">
                    <div>
                        <small class="text-muted">Current category image</small>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Category Image -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $category->image ? 'Change Image' : 'Add Image' }}</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="image">Category Image</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*" onchange="previewImage(this)">
                            <label class="custom-file-label" for="image">Choose new image...</label>
                        </div>
                        <small class="form-text text-muted">
                            Leave empty to keep current image. Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB.
                        </small>
                        @error('image')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Image Preview -->
                    <div id="image-preview" class="mt-3" style="display: none;">
                        <img id="preview-img" src="" class="img-fluid img-thumbnail" 
                             style="max-height: 200px; width: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
            
            <!-- Publishing -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Publishing</h3>
                </div>
                <div class="card-body">
                    <!-- Status -->
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" 
                                   name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                        <small class="form-text text-muted">
                            Only active categories will be visible to customers.
                        </small>
                    </div>
                    
                    <!-- Category Stats -->
                    <hr>
                    <div class="text-muted">
                        <p><strong>Slug:</strong> {{ $category->slug }}</p>
                        <p><strong>Created:</strong> {{ $category->created_at->format('M d, Y') }}</p>
                        <p><strong>Updated:</strong> {{ $category->updated_at->format('M d, Y') }}</p>
                        @if($category->products_count ?? 0 > 0)
                            <p><strong>Products:</strong> {{ $category->products_count ?? 0 }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Submit Buttons -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> View Category
                    </a>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Category
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@stop

@section('js')
<script>
function previewImage(input) {
    var preview = document.getElementById('image-preview');
    var previewImg = document.getElementById('preview-img');
    
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
        
        // Update file label
        input.nextElementSibling.innerHTML = input.files[0].name;
    } else {
        preview.style.display = 'none';
        input.nextElementSibling.innerHTML = 'Choose new image...';
    }
}

// Auto-generate slug preview
$(document).ready(function() {
    var originalName = '{{ $category->name }}';
    
    $('#name').on('input', function() {
        var name = $(this).val();
        var slug = name.toLowerCase()
                      .replace(/[^\w\s-]/g, '') // Remove special characters
                      .replace(/\s+/g, '-')     // Replace spaces with hyphens
                      .replace(/-+/g, '-')      // Replace multiple hyphens with single
                      .trim('-');               // Remove leading/trailing hyphens
        
        // Show slug preview only if name changed
        if (name && name !== originalName) {
            if (!$('#slug-preview').length) {
                $('#name').after('<small id="slug-preview" class="form-text text-info">New slug: ' + slug + '</small>');
            } else {
                $('#slug-preview').text('New slug: ' + slug);
            }
        } else {
            $('#slug-preview').remove();
        }
    });
});
</script>
@stop
