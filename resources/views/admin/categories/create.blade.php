@extends('adminlte::page')

@section('title', 'Add Category')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-plus"></i> Add New Category</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Categories
        </a>
    </div>
@stop

@section('content')
<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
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
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Description -->
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" 
                                  placeholder="Brief description of the category...">{{ old('description') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Category Image -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Category Image</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="image">Category Image</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*" onchange="previewImage(this)">
                            <label class="custom-file-label" for="image">Choose image...</label>
                        </div>
                        <small class="form-text text-muted">
                            Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB.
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
                                   name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                        <small class="form-text text-muted">
                            Only active categories will be visible to customers.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Submit Buttons -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Category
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
        input.nextElementSibling.innerHTML = 'Choose image...';
    }
}

// Auto-generate slug preview
$(document).ready(function() {
    $('#name').on('input', function() {
        var name = $(this).val();
        var slug = name.toLowerCase()
                      .replace(/[^\w\s-]/g, '') // Remove special characters
                      .replace(/\s+/g, '-')     // Replace spaces with hyphens
                      .replace(/-+/g, '-')      // Replace multiple hyphens with single
                      .trim('-');               // Remove leading/trailing hyphens
        
        // Show slug preview (if you want to add this feature)
        if (name) {
            if (!$('#slug-preview').length) {
                $('#name').after('<small id="slug-preview" class="form-text text-muted">Slug: ' + slug + '</small>');
            } else {
                $('#slug-preview').text('Slug: ' + slug);
            }
        } else {
            $('#slug-preview').remove();
        }
    });
});
</script>
@stop
