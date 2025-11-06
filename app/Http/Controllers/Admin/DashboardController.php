<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Initialize stats with safe defaults
        $stats = [
            'total_users' => 0,
            'total_bookings' => 0,
            'total_flights' => 0,
            'total_revenue' => 0,
            'pending_bookings' => 0,
            'b2b_users' => 0,
            'b2c_users' => 0,
        ];

        try {
            // Try to fetch stats, but don't fail if tables don't exist yet
            $stats = [
                'total_users' => DB::table('users')->count() ?? 0,
                'total_bookings' => DB::table('bookings')->count() ?? 0,
                'total_flights' => DB::table('flights')->count() ?? 0,
                'total_revenue' => DB::table('bookings')->where('status', 'Confirmed')->sum('total_price') ?? 0,
                'pending_bookings' => DB::table('bookings')->where('status', 'Pending')->count() ?? 0,
                'b2b_users' => DB::table('users')->where('user_type', 'B2B')->count() ?? 0,
                'b2c_users' => DB::table('users')->where('user_type', 'B2C')->count() ?? 0,
            ];

            $recent_bookings = DB::table('bookings')
                ->join('users', 'bookings.user_id', '=', 'users.id')
                ->join('flights', 'bookings.flight_id', '=', 'flights.id')
                ->select('bookings.*', 'users.first_name', 'users.last_name', 'flights.airline', 'flights.flight_number')
                ->orderBy('bookings.created_at', 'desc')
                ->limit(10)
                ->get();
        } catch (\Exception $e) {
            // If tables don't exist, use empty collections
            $recent_bookings = collect([]);
        }

        return view('admin.dashboard', compact('stats', 'recent_bookings'));
    }
}

