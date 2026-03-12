@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-tachometer-alt me-2" style="color: #800020;"></i>Dashboard
    </h1>
</div>

<!-- Main Stats Cards - Using only burgundy colors -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #800020; border-radius: 10px;">
            <div class="card-body">
                <div class="row align-items-center">       
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #800020;">
                            <i class="fas fa-users me-1"></i> Total Users
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['total_users'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x" style="color: #800020; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #800020; border-radius: 10px;">
            <div class="card-body">
                <div class="row align-items-center">       
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #800020;">
                            <i class="fas fa-box me-1"></i> Total Products
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['total_products'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x" style="color: #800020; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #800020; border-radius: 10px;">
            <div class="card-body">
                <div class="row align-items-center">       
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #800020;">
                            <i class="fas fa-tags me-1"></i> Categories
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['total_categories'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x" style="color: #800020; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #800020; border-radius: 10px;">
            <div class="card-body">
                <div class="row align-items-center">       
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #800020;">
                            <i class="fas fa-calendar-check me-1"></i> Total Bookings
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['total_bookings'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check fa-2x" style="color: #800020; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Booking Status Cards - New row for booking statistics -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #ffc107; border-radius: 10px;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #ffc107;">
                            <i class="fas fa-clock me-1"></i> Pending Bookings
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['pending_bookings'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x" style="color: #ffc107; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #28a745; border-radius: 10px;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #28a745;">
                            <i class="fas fa-check-circle me-1"></i> Confirmed Bookings
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['confirmed_bookings'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x" style="color: #28a745; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #17a2b8; border-radius: 10px;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #17a2b8;">
                            <i class="fas fa-check-double me-1"></i> Completed Bookings
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['completed_bookings'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-double fa-2x" style="color: #17a2b8; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #dc3545; border-radius: 10px;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #dc3545;">
                            <i class="fas fa-times-circle me-1"></i> Cancelled Bookings
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['cancelled_bookings'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-times-circle fa-2x" style="color: #dc3545; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Today's & Upcoming Stats Row -->
<div class="row mb-4">
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #800020; border-radius: 10px; background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #800020;">
                            <i class="fas fa-calendar-day me-1"></i> Today's Appointments
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['today_bookings'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-day fa-2x" style="color: #800020; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card h-100 py-2" style="border-left: 4px solid #800020; border-radius: 10px; background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #800020;">
                            <i class="fas fa-calendar-week me-1"></i> Upcoming Bookings
                        </div>
                        <div class="h3 mb-0 font-weight-bold">{{ $stats['upcoming_bookings'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-week fa-2x" style="color: #800020; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Popular Products Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-star me-2"></i>Most Popular Products</h5>
            </div>
            <div class="card-body">
                @if(isset($stats['popular_products']) && count($stats['popular_products']) > 0)
                    <div class="row">
                        @foreach($stats['popular_products'] as $popular)
                            <div class="col-md-4 mb-3">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="me-3">
                                        <i class="fas fa-crown fa-2x" style="color: #FFD700;"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ $popular->product->name ?? 'Unknown Product' }}</h6>
                                        <small class="text-muted">{{ $popular->total }} bookings</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No popular products data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Products by Category</h5>
            </div>
            <div class="card-body">
                @if(isset($stats['products_by_category']) && count($stats['products_by_category']) > 0)
                    @foreach($stats['products_by_category'] as $category => $count)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>{{ $category }}</span>
                                <span class="fw-bold">{{ $count }} products</span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar"  
                                     role="progressbar"    
                                     style="width: {{ ($count / ($stats['total_products'] ?: 1)) * 100 }}%; background-color: #800020;"
                                     aria-valuenow="{{ $count }}"
                                     aria-valuemin="0"     
                                     aria-valuemax="{{ $stats['total_products'] ?? 1 }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted mb-0">No products yet</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Monthly Bookings ({{ date('Y') }})</h5>        
            </div>
            <div class="card-body">
                @if(isset($stats['monthly_bookings']) && count($stats['monthly_bookings']) > 0) 
                    <div style="height: 200px; display: flex; align-items: flex-end; gap: 10px;">
                        @for($m = 1; $m <= 12; $m++)       
                            @php
                                $monthName = date('M', mktime(0, 0, 0, $m, 1));
                                $count = $stats['monthly_bookings'][$m] ?? 0;
                                $maxCount = max($stats['monthly_bookings']) ?: 1;
                                $height = ($count / $maxCount) * 150;
                            @endphp
                            <div style="flex: 1; text-align: center;">
                                <div style="height: 150px; display: flex; flex-direction: column-reverse;">
                                    <div style="height: {{ $height }}px; background-color: #800020; width: 100%; border-radius: 5px 5px 0 0;"></div>
                                </div>
                                <span style="font-size: 12px;">{{ $monthName }}</span>
                                <span style="font-size: 11px; display: block;">{{ $count }}</span>
                            </div>
                        @endfor
                    </div>
                @else
                    <p class="text-muted mb-0">No bookings this year</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Data Row -->
<div class="row">
    <!-- Recent Users -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Recent Users</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">  
                    @forelse($stats['recent_users'] ?? [] as $user)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-user-circle me-2" style="color: #800020;"></i>
                                <span style="font-weight: 500;">{{ $user->name }}</span>
                            </div>
                            <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No recent users</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Bookings</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">  
                    @forelse($stats['recent_bookings'] ?? [] as $booking)
                        <div class="list-group-item">      
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-user me-2" style="color: #800020;"></i>
                                    <span style="font-weight: 500;">{{ $booking->user->name ?? 'Unknown' }}</span>    
                                </div>
                                <small class="text-muted">{{ $booking->created_at->diffForHumans() }}</small>
                            </div>
                            <small style="color: #800020;">{{ $booking->service ?? 'Booking' }}</small>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No recent bookings</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('admin.products.create') }}" class="btn w-100 py-3"
                           style="background-color: #800020; color: white; border: none;">
                            <i class="fas fa-plus-circle mb-2 d-block fa-2x"></i>
                            Add Product
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.categories.create') }}" class="btn w-100 py-3"
                           style="background-color: #800020; color: white; border: none;">
                            <i class="fas fa-tags mb-2 d-block fa-2x"></i>
                            Add Category
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.bookings.index') }}" class="btn w-100 py-3"
                           style="background-color: #800020; color: white; border: none;">
                            <i class="fas fa-calendar-alt mb-2 d-block fa-2x"></i>
                            View Bookings
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.users.index') }}" class="btn w-100 py-3"
                           style="background-color: #800020; color: white; border: none;">
                            <i class="fas fa-cog mb-2 d-block fa-2x"></i>
                            Manage Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection