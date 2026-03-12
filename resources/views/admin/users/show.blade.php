@extends('admin.layouts.app')

@section('title', 'User Details')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-user me-2" style="color: #800020;"></i>User Details
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <a href="{{ route('admin.users.edit', $user) }}" class="btn" style="background-color: #800020; color: white;">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>User Information</h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <div class="bg-light rounded-circle d-inline-flex p-4" style="background-color: #800020 !important;">
                        <i class="fas fa-user-circle fa-5x" style="color: white;"></i>
                    </div>
                </div>
                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->email }}</p>
                
                <div class="mt-3">
                    @if($user->is_admin)
                        <span class="badge p-2" style="background-color: #800020; font-size: 0.9rem;">
                            <i class="fas fa-crown"></i> Administrator
                        </span>
                    @else
                        <span class="badge p-2" style="background-color: #6c757d; font-size: 0.9rem;">
                            <i class="fas fa-user"></i> Customer
                        </span>
                    @endif

                    @if($user->email_verified_at)
                        <span class="badge p-2" style="background-color: #28a745; font-size: 0.9rem;">
                            <i class="fas fa-check-circle"></i> Verified
                        </span>
                    @else
                        <span class="badge p-2" style="background-color: #ffc107; color: #333; font-size: 0.9rem;">
                            <i class="fas fa-exclamation-triangle"></i> Unverified
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Account Timeline</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Joined
                        <span class="badge" style="background-color: #800020;">{{ $user->created_at->format('M d, Y') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Last Updated
                        <span class="badge" style="background-color: #800020;">{{ $user->updated_at->format('M d, Y') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Recent Bookings</h5>
            </div>
            <div class="card-body">
                @if($user->bookings && $user->bookings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->bookings->take(5) as $booking)
                                <tr>
                                    <td>#{{ $booking->id }}</td>
                                    <td>{{ $booking->service ?? 'Consultation' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => '#ffc107',
                                                'confirmed' => '#28a745',
                                                'completed' => '#17a2b8',
                                                'cancelled' => '#dc3545',
                                            ];
                                            $status = $booking->status ?? 'pending';
                                        @endphp
                                        <span class="badge" style="background-color: {{ $statusColors[$status] ?? '#6c757d' }};">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>UGX {{ number_format($booking->amount ?? 0) }}</td>
                                    <td>
                                        <a href="{{ route('admin.bookings.show', $booking) }}" 
                                           class="btn btn-sm" style="background-color: #17a2b8; color: white;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($user->bookings->count() > 5)
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-sm" style="background-color: #800020; color: white;">
                                View All Bookings
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-muted mb-0">This user has no bookings yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection