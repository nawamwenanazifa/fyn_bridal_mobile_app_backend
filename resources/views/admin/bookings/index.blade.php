@extends('admin.layouts.app')

@section('title', 'Manage Bookings')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-calendar-check me-2" style="color: #800020;"></i>Bookings
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.bookings.create') }}" class="btn" style="background-color: #800020; color: white;">
            <i class="fas fa-plus-circle"></i> Add New Booking
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #d4edda; color: #155724; border-left: 4px solid #800020;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background-color: #f8d7da; color: #721c24; border-left: 4px solid #800020;">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-md-4">
                <select class="form-select" id="statusFilter">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="date" class="form-control" id="dateFilter" placeholder="Filter by date">
            </div>
            <div class="col-md-4">
                <button class="btn w-100" style="background-color: #800020; color: white;" onclick="applyFilters()">
                    <i class="fas fa-filter"></i> Apply Filters
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>
                            <strong>{{ $booking->user->name ?? 'Guest' }}</strong><br>
                            <small>{{ $booking->user->email ?? 'N/A' }}</small>
                        </td>
                        <td>{{ $booking->service ?? 'Consultation' }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}<br>
                            <small>{{ \Carbon\Carbon::parse($booking->booking_time ?? '09:00')->format('h:i A') }}</small>
                        </td>
                        <td>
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
                            <span class="badge" style="background-color: {{ $color['bg'] }}; color: {{ $color['text'] }};">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td>UGX {{ number_format($booking->amount ?? 0) }}</td>
                        <td>{{ $booking->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.bookings.show', $booking) }}" 
                               class="btn btn-sm" style="background-color: #17a2b8; color: white;" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.bookings.edit', $booking) }}" 
                               class="btn btn-sm" style="background-color: #800020; color: white;" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.bookings.destroy', $booking) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background-color: #dc3545; color: white;" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No bookings found.</p>
                            <a href="{{ route('admin.bookings.create') }}" class="btn" style="background-color: #800020; color: white;">
                                Add Your First Booking
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $bookings->links() }}
        </div>
    </div>
</div>

<script>
function applyFilters() {
    const status = document.getElementById('statusFilter').value;
    const date = document.getElementById('dateFilter').value;
    
    let url = new URL(window.location.href);
    if (status) url.searchParams.set('status', status);
    else url.searchParams.delete('status');
    
    if (date) url.searchParams.set('date', date);
    else url.searchParams.delete('date');
    
    window.location.href = url.toString();
}
</script>
@endsection