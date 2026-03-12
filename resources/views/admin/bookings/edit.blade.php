@extends('admin.layouts.app')

@section('title', 'Edit Booking')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-edit me-2" style="color: #800020;"></i>Edit Booking
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Bookings
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <!-- Customer (read-only) -->
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <input type="text" 
                               class="form-control" 
                               value="{{ $booking->user->name ?? 'Guest' }} ({{ $booking->user->email ?? 'N/A' }})" 
                               readonly>
                    </div>

                    <!-- Service -->
                    <div class="mb-3">
                        <label for="service" class="form-label">Service Type *</label>
                        <select class="form-select @error('service') is-invalid @enderror" 
                                id="service" 
                                name="service" 
                                required>
                            <option value="">Select Service</option>
                            <option value="Consultation" {{ old('service', $booking->service) == 'Consultation' ? 'selected' : '' }}>Consultation</option>
                            <option value="Fitting" {{ old('service', $booking->service) == 'Fitting' ? 'selected' : '' }}>Fitting</option>
                            <option value="Custom Design" {{ old('service', $booking->service) == 'Custom Design' ? 'selected' : '' }}>Custom Design</option>
                            <option value="Rental" {{ old('service', $booking->service) == 'Rental' ? 'selected' : '' }}>Rental</option>
                            <option value="Purchase" {{ old('service', $booking->service) == 'Purchase' ? 'selected' : '' }}>Purchase</option>
                        </select>
                        @error('service')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Amount -->
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (UGX) *</label>
                        <input type="number" 
                               class="form-control @error('amount') is-invalid @enderror" 
                               id="amount" 
                               name="amount" 
                               value="{{ old('amount', $booking->amount) }}" 
                               min="0" 
                               step="1000"
                               required>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- Booking Date -->
                    <div class="mb-3">
                        <label for="booking_date" class="form-label">Booking Date *</label>
                        <input type="date" 
                               class="form-control @error('booking_date') is-invalid @enderror" 
                               id="booking_date" 
                               name="booking_date" 
                               value="{{ old('booking_date', \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d')) }}" 
                               required>
                        @error('booking_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Booking Time -->
                    <div class="mb-3">
                        <label for="booking_time" class="form-label">Booking Time *</label>
                        <select class="form-select @error('booking_time') is-invalid @enderror" 
                                id="booking_time" 
                                name="booking_time" 
                                required>
                            <option value="">Select Time</option>
                            <option value="09:00" {{ old('booking_time', $booking->booking_time) == '09:00' ? 'selected' : '' }}>09:00 AM</option>
                            <option value="10:00" {{ old('booking_time', $booking->booking_time) == '10:00' ? 'selected' : '' }}>10:00 AM</option>
                            <option value="11:00" {{ old('booking_time', $booking->booking_time) == '11:00' ? 'selected' : '' }}>11:00 AM</option>
                            <option value="12:00" {{ old('booking_time', $booking->booking_time) == '12:00' ? 'selected' : '' }}>12:00 PM</option>
                            <option value="14:00" {{ old('booking_time', $booking->booking_time) == '14:00' ? 'selected' : '' }}>02:00 PM</option>
                            <option value="15:00" {{ old('booking_time', $booking->booking_time) == '15:00' ? 'selected' : '' }}>03:00 PM</option>
                            <option value="16:00" {{ old('booking_time', $booking->booking_time) == '16:00' ? 'selected' : '' }}>04:00 PM</option>
                            <option value="17:00" {{ old('booking_time', $booking->booking_time) == '17:00' ? 'selected' : '' }}>05:00 PM</option>
                        </select>
                        @error('booking_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" 
                                name="status">
                            <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ old('status', $booking->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Notes -->
                <div class="col-12">
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes / Special Requests</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" 
                                  name="notes" 
                                  rows="3">{{ old('notes', $booking->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn" style="background-color: #800020; color: white;">
                    <i class="fas fa-save"></i> Update Booking
                </button>
            </div>
        </form>
    </div>
</div>
@endsection