@extends('admin.layouts.app')

@section('title', 'Add Booking')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-plus-circle me-2" style="color: #800020;"></i>Add New Booking
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Bookings
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.bookings.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <!-- Customer Selection -->
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Customer *</label>
                        <select class="form-select @error('user_id') is-invalid @enderror" 
                                id="user_id" 
                                name="user_id" 
                                required>
                            <option value="">Select Customer</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Service -->
                    <div class="mb-3">
                        <label for="service" class="form-label">Service Type *</label>
                        <select class="form-select @error('service') is-invalid @enderror" 
                                id="service" 
                                name="service" 
                                required>
                            <option value="">Select Service</option>
                            <option value="Consultation" {{ old('service') == 'Consultation' ? 'selected' : '' }}>Consultation</option>
                            <option value="Fitting" {{ old('service') == 'Fitting' ? 'selected' : '' }}>Fitting</option>
                            <option value="Custom Design" {{ old('service') == 'Custom Design' ? 'selected' : '' }}>Custom Design</option>
                            <option value="Rental" {{ old('service') == 'Rental' ? 'selected' : '' }}>Rental</option>
                            <option value="Purchase" {{ old('service') == 'Purchase' ? 'selected' : '' }}>Purchase</option>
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
                               value="{{ old('amount') }}" 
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
                               value="{{ old('booking_date') }}" 
                               min="{{ date('Y-m-d') }}"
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
                            <option value="09:00" {{ old('booking_time') == '09:00' ? 'selected' : '' }}>09:00 AM</option>
                            <option value="10:00" {{ old('booking_time') == '10:00' ? 'selected' : '' }}>10:00 AM</option>
                            <option value="11:00" {{ old('booking_time') == '11:00' ? 'selected' : '' }}>11:00 AM</option>
                            <option value="12:00" {{ old('booking_time') == '12:00' ? 'selected' : '' }}>12:00 PM</option>
                            <option value="14:00" {{ old('booking_time') == '14:00' ? 'selected' : '' }}>02:00 PM</option>
                            <option value="15:00" {{ old('booking_time') == '15:00' ? 'selected' : '' }}>03:00 PM</option>
                            <option value="16:00" {{ old('booking_time') == '16:00' ? 'selected' : '' }}>04:00 PM</option>
                            <option value="17:00" {{ old('booking_time') == '17:00' ? 'selected' : '' }}>05:00 PM</option>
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
                            <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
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
                                  rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="reset" class="btn btn-secondary me-2">Reset</button>
                <button type="submit" class="btn" style="background-color: #800020; color: white;">
                    <i class="fas fa-save"></i> Create Booking
                </button>
            </div>
        </form>
    </div>
</div>
@endsection