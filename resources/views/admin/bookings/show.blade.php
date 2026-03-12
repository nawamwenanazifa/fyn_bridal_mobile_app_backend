@extends('admin.layouts.app')

@section('title', 'Booking Details')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-calendar-check me-2" style="color: #800020;"></i>Booking Details
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn" style="background-color: #800020; color: white;">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Booking Information</h5>
            </div>
            <div class="card-body">
                @php
                    $statusColors = [
                        'pending' => ['bg' => '#ffc107', 'text' => 'dark'],
                        'confirmed' => ['bg' => '#28a745', 'text' => 'white'],
                        'completed' => ['bg' => '#17a2b8', 'text' => 'white'],
                        'cancelled' => ['bg' => '#dc3545', 'text' => 'white'],
                    ];
                    $status = $booking->status ?? 'pending';
                    $color = $statusColors[$status] ?? ['bg' => '#6c757d', 'text' => 'white'];
                @endphp

                <div class="text-center mb-4">
                    <span class="badge p-3" style="background-color: {{ $color['bg'] }}; color: {{ $color['text'] }}; font-size: 1rem;">
                        {{ strtoupper($status) }}
                    </span>
                </div>

                <table class="table">
                    <tr>
                        <th style="color: #800020; width: 150px;">Booking ID:</th>
                        <td><strong>#{{ $booking->id }}</strong></td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Service:</th>
                        <td>{{ $booking->service ?? 'Consultation' }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Amount:</th>
                        <td><strong>UGX {{ number_format($booking->amount ?? 0) }}</strong></td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Booking Date:</th>
                        <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('l, F d, Y') }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Booking Time:</th>
                        <td>{{ \Carbon\Carbon::parse($booking->booking_time ?? '09:00')->format('h:i A') }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Created:</th>
                        <td>{{ $booking->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th style="color: #800020;">Last Updated:</th>
                        <td>{{ $booking->updated_at->format('M d, Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Customer Information</h5>
            </div>
            <div class="card-body">
                @if($booking->user)
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> {{ $booking->user->name }}</p>
                            <p><strong>Email:</strong> {{ $booking->user->email }}</p>
                            <p><strong>Phone:</strong> {{ $booking->user->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Customer Since:</strong> {{ $booking->user->created_at->format('M d, Y') }}</p>
                            <p><strong>Total Bookings:</strong> {{ $booking->user->bookings->count() }}</p>
                        </div>
                    </div>
                @else
                    <p class="text-muted">Customer information not available</p>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Notes</h5>
            </div>
            <div class="card-body">
                <p>{{ $booking->notes ?? 'No notes provided.' }}</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Status History</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Booking Created
                        <span class="badge" style="background-color: #800020;">{{ $booking->created_at->format('M d, Y H:i') }}</span>
                    </li>
                    @if($booking->status == 'confirmed')
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Booking Confirmed
                            <span class="badge" style="background-color: #28a745;">{{ $booking->updated_at->format('M d, Y H:i') }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection