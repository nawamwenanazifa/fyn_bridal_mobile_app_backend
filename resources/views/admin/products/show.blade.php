@extends('admin.layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-box me-2" style="color: #800020;"></i>Product Details
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <a href="{{ route('admin.products.edit', $product) }}" class="btn" style="background-color: #800020; color: white;">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="{{ $product->name }}" 
                         class="img-fluid rounded" 
                         style="max-height: 300px; object-fit: cover;">
                @else
                    <div class="bg-light p-5 rounded">
                        <i class="fas fa-image fa-5x text-muted"></i>
                        <p class="mt-2">No image available</p>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table">
                    <tr>
                        <th style="width: 150px; color: #800020;">ID:</th>
                        <td>{{ $product->id }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Name:</th>
                        <td>{{ $product->name }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Category:</th>
                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Price:</th>
                        <td>UGX {{ number_format($product->price) }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Color:</th>
                        <td>{{ $product->color ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Description:</th>
                        <td>{{ $product->description ?? 'No description' }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Stock Status:</th>
                        <td>
                            @if($product->in_stock)
                                <span class="badge" style="background-color: #28a745;">In Stock</span>
                            @else
                                <span class="badge" style="background-color: #dc3545;">Out of Stock</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Featured:</th>
                        <td>
                            @if($product->is_featured)
                                <span class="badge" style="background-color: #800020;">Featured</span>
                            @else
                                <span class="badge" style="background-color: #6c757d;">No</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Created:</th>
                        <td>{{ $product->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Last Updated:</th>
                        <td>{{ $product->updated_at->format('M d, Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection