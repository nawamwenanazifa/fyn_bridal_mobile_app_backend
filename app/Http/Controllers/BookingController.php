<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // GET /api/bookings
    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->latest()
            ->get()
            ->map(function ($b) {
                return [
                    'id'            => $b->booking_reference,
                    'status'        => $b->status,
                    'service'       => $b->service,
                    'product_name'  => $b->product_name,
                    'customer_name' => $b->customer_name,
                    'phone'         => $b->phone,
                    'email'         => $b->email,
                    'booking_date'  => $b->booking_date
                                        ?->format('Y-m-d H:i:s'),
                    'address'       => $b->address,
                    'notes'         => $b->notes,
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $bookings,
        ]);
    }

    // POST /api/bookings
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'nullable|email',
            'service'       => 'required|string',
            'booking_date'  => 'required|string',
            'address'       => 'nullable|string',
            'notes'         => 'nullable|string',
            'product_name'  => 'nullable|string',
        ]);

        $booking = Booking::create([
            'user_id'       => auth()->id(),
            'customer_name' => $request->customer_name,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'service'       => $request->service,
            'booking_date'  => $request->booking_date,
            'address'       => $request->address,
            'notes'         => $request->notes,
            'product_name'  => $request->product_name,
            'status'        => 'upcoming',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data'    => [
                'id' => $booking->booking_reference,
            ],
        ], 201);
    }

    // PUT /api/bookings/{id}/cancel
    public function cancel($id)
    {
        $booking = Booking::where('booking_reference', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($booking->status !== 'upcoming') {
            return response()->json([
                'success' => false,
                'message' => 'Only upcoming bookings can be cancelled',
            ], 422);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully',
        ]);
    }

    // GET /api/bookings/{id}
    public function show($id)
    {
        $booking = Booking::where('booking_reference', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data'    => $booking,
        ]);
    }
}