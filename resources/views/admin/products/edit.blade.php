@extends('adminlte::page')

@section('title', 'Edit Product')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-edit"></i> Edit Product: {{ $product->name }}</h1>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
    </div>
@stop

@section('content')
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="row">
        <!-- Basic Information -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Product Information</h3>
                </div>
                <div class="card-body">
                    <!-- Product Name -->
                    <div class="form-group">
                        <label for="name">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $product->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Short Description -->
                    <div class="form-group">
                        <label for="short_description">Short Description</label>
                        <textarea class="form-control @error('short_description') is-invalid @enderror" 
                                  id="short_description" name="short_description" rows="2" 
                                  placeholder="Brief product description...">{{ old('short_description', $product->short_description) }}</textarea>
                        @error('short_description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Description -->
                    <div class="form-group">
                        <label for="description">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="5" required 
                                  placeholder="Detailed product description...">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Current Images -->
            @if($product->images)
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Current Images</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach(json_decode($product->images) as $index => $image)
                        <div class="col-md-3 mb-3">
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" style="height: 100px; object-fit: cover;">
                                <button type="button" class="btn btn-danger btn-sm position-absolute" 
                                        style="top: 5px; right: 5px;" onclick="removeCurrentImage({{ $index }})">
                                    <i class="fas fa-times"></i>
                                </button>
                                <input type="hidden" name="existing_images[]" value="{{ $image }}" id="existing_image_{{ $index }}">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
            
            <!-- New Product Images -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Add New Images</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="images">New Product Images</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input @error('images.*') is-invalid @enderror" 
                                   id="images" name="images[]" multiple accept="image/*" onchange="previewImages(this)">
                            <label class="custom-file-label" for="images">Choose new images...</label>
                        </div>
                        <small class="form-text text-muted">
                            Select multiple images. Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB each.
                        </small>
                        @error('images.*')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Image Preview -->
                    <div id="image-preview" class="row mt-3"></div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Publishing -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Publishing</h3>
                </div>
                <div class="card-body">
                    <!-- Category -->
                    <div class="form-group">
                        <label for="category_id">Category <span class="text-danger">*</span></label>
                        <select class="form-control @error('category_id') is-invalid @enderror" 
                                id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Status -->
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" 
                                   name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                    </div>
                    
                    <!-- Featured -->
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_featured" 
                                   name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_featured">Featured Product</label>
                        </div>
                    </div>
                    
                    <!-- Product Stats -->
                    <hr>
                    <div class="text-muted">
                        <p><strong>Created:</strong> {{ $product->created_at->format('M d, Y') }}</p>
                        <p><strong>Updated:</strong> {{ $product->updated_at->format('M d, Y') }}</p>
                        <p><strong>Views:</strong> {{ number_format($product->views ?? 0) }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Pricing & Inventory -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Pricing & Inventory</h3>
                </div>
                <div class="card-body">
                    <!-- Price -->
                    <div class="form-group">
                        <label for="price">Regular Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                   id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="0.01" required>
                        </div>
                        @error('price')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Sale Price -->
                    <div class="form-group">
                        <label for="sale_price">Sale Price</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" class="form-control @error('sale_price') is-invalid @enderror" 
                                   id="sale_price" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" min="0" step="0.01">
                        </div>
                        <small class="form-text text-muted">Leave empty if no sale price</small>
                        @error('sale_price')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Stock -->
                    <div class="form-group">
                        <label for="stock">Stock Quantity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                               id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
                        @error('stock')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Weight -->
                    <div class="form-group">
                        <label for="weight">Weight (kg)</label>
                        <input type="number" class="form-control @error('weight') is-invalid @enderror" 
                               id="weight" name="weight" value="{{ old('weight', $product->weight) }}" min="0" step="0.01">
                        @error('weight')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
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
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <a href="{{ route('admin.products.show', $product) }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> View Product
                    </a>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Product
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@stop

@section('css')
<style>
.image-preview {
    position: relative;
    display: inline-block;
    margin: 5px;
}

.image-preview img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border: 2px solid #ddd;
    border-radius: 4px;
}

.remove-image {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 12px;
    cursor: pointer;
}
</style>
@stop

@section('js')
<script>
function previewImages(input) {
    var preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    
    if (input.files) {
        var filesAmount = input.files.length;
        
        for (i = 0; i < filesAmount; i++) {
            var reader = new FileReader();
            
            reader.onload = function(event) {
                var imgContainer = document.createElement('div');
                imgContainer.className = 'col-md-3 mb-2';
                
                var img = document.createElement('img');
                img.src = event.target.result;
                img.className = 'img-thumbnail';
                img.style.height = '100px';
                img.style.objectFit = 'cover';
                
                imgContainer.appendChild(img);
                preview.appendChild(imgContainer);
            }
            
            reader.readAsDataURL(input.files[i]);
        }
    }
    
    // Update file label
    var fileName = input.files.length > 1 ? input.files.length + ' files selected' : input.files[0].name;
    input.nextElementSibling.innerHTML = fileName;
}

function removeCurrentImage(index) {
    if (confirm('Are you sure you want to remove this image?')) {
        document.getElementById('existing_image_' + index).remove();
        event.target.closest('.col-md-3').remove();
    }
}

// Form validation
$(document).ready(function() {
    $('#sale_price').on('input', function() {
        var regularPrice = parseFloat($('#price').val()) || 0;
        var salePrice = parseFloat($(this).val()) || 0;
        
        if (salePrice > 0 && salePrice >= regularPrice) {
            $(this).addClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
            $(this).after('<div class="invalid-feedback">Sale price must be less than regular price</div>');
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
        }
    });
});
</script>
@stop
