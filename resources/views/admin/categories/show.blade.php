@extends('admin.layouts.app')

@section('title', 'Category Details')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-tags me-2" style="color: #800020;"></i>Category Details
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <a href="{{ route('admin.categories.edit', $category) }}" class="btn" style="background-color: #800020; color: white;">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Category Info</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th style="color: #800020; width: 120px;">ID:</th>
                        <td>{{ $category->id }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Name:</th>
                        <td><strong>{{ $category->name }}</strong></td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Icon:</th>
                        <td>
                            @if($category->icon)
                                <i class="fas {{ $category->icon }}"></i> {{ $category->icon }}
                            @else
                                <span class="badge" style="background-color: #6c757d;">No icon</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Products:</th>
                        <td>
                            <span class="badge" style="background-color: #800020;">
                                {{ $category->products->count() }} products
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Created:</th>
                        <td>{{ $category->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Updated:</th>
                        <td>{{ $category->updated_at->format('M d, Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-box me-2"></i>Products in this Category</h5>
            </div>
            <div class="card-body">
                @if($category->products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" 
                                                 alt="{{ $product->name }}" 
                                                 style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px;">
                                        @else
                                            <span class="badge" style="background-color: #6c757d;">No image</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>UGX {{ number_format($product->price) }}</td>
                                    <td>
                                        @if($product->in_stock)
                                            <span class="badge" style="background-color: #28a745;">In Stock</span>
                                        @else
                                            <span class="badge" style="background-color: #dc3545;">Out of Stock</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.products.show', $product) }}" 
                                           class="btn btn-sm" style="background-color: #17a2b8; color: white;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No products in this category yet.</p>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-align-left me-2"></i>Description</h5>
            </div>
            <div class="card-body">
                <p>{{ $category->description ?? 'No description provided.' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection