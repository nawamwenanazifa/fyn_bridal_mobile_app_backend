<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            // Basic counts
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_bookings' => Booking::count(),
            
            // Booking status counts
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'cancelled_bookings' => Booking::where('status', 'cancelled')->count(),

            // Recent items
            'recent_users' => User::latest()->take(5)->get(),
            'recent_bookings' => Booking::with('user')->latest()->take(5)->get(),
            'recent_products' => Product::with('category')->latest()->take(5)->get(),

            // Popular products
            'popular_products' => Booking::with('product')
                ->select('product_id', DB::raw('count(*) as total'))
                ->whereNotNull('product_id')
                ->groupBy('product_id')
                ->orderBy('total', 'desc')
                ->take(5)
                ->get(),

            // Products by category for chart
            'products_by_category' => Category::withCount('products')
                ->having('products_count', '>', 0)
                ->get()
                ->pluck('products_count', 'name'),

            // Monthly bookings for chart
            'monthly_bookings' => $this->getMonthlyBookings(),
            
            // Today's and upcoming bookings
            'today_bookings' => Booking::whereDate('appointment_date', today())->count(),
            'upcoming_bookings' => Booking::where('appointment_date', '>', today())
                ->where('status', 'confirmed')
                ->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Get monthly bookings for the current year
     */
    private function getMonthlyBookings()
    {
        // Get bookings grouped by month for the current year
        $monthlyBookings = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();
        
        // Fill in missing months with 0
        $bookings = [];
        for ($i = 1; $i <= 12; $i++) {
            $bookings[$i] = $monthlyBookings[$i] ?? 0;
        }
        
        return $bookings;
    }
}