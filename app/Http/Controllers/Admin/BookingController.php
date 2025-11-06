<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        try {
            $bookings = DB::table('bookings')
                ->join('users', 'bookings.user_id', '=', 'users.id')
                ->join('flights', 'bookings.flight_id', '=', 'flights.id')
                ->select('bookings.*', 'users.first_name', 'users.last_name', 'users.email', 'flights.airline', 'flights.flight_number', 'flights.origin', 'flights.destination')
                ->orderBy('bookings.created_at', 'desc')
                ->paginate(20);
        } catch (\Exception $e) {
            $bookings = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
        }

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        try {
            $booking = DB::table('bookings')
                ->join('users', 'bookings.user_id', '=', 'users.id')
                ->join('flights', 'bookings.flight_id', '=', 'flights.id')
                ->select('bookings.*', 'users.first_name', 'users.last_name', 'users.email', 'users.phone', 'flights.*')
                ->where('bookings.id', $id)
                ->first();

            if (!$booking) {
                abort(404);
            }
        } catch (\Exception $e) {
            abort(404);
        }

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Confirmed,Cancelled'
        ]);

        DB::table('bookings')->where('id', $id)->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Booking status updated');
    }
}

