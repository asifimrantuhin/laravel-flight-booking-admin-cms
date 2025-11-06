<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlightController extends Controller
{
    public function index()
    {
        try {
            $flights = DB::table('flights')
                ->orderBy('departure_time', 'desc')
                ->paginate(20);
        } catch (\Exception $e) {
            $flights = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
        }

        return view('admin.flights.index', compact('flights'));
    }

    public function create()
    {
        try {
            $cities = DB::table('cities')->orderBy('name')->get();
        } catch (\Exception $e) {
            $cities = collect([]);
        }
        return view('admin.flights.create', compact('cities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'airline' => 'required|string|max:100',
            'flight_number' => 'required|string|max:20',
            'origin' => 'required|string|max:10',
            'destination' => 'required|string|max:10',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'duration' => 'required|string|max:20',
            'class' => 'required|in:Economy,Premium Economy,Business,First',
            'price' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:0',
        ]);

        try {
            DB::table('flights')->insert($validated);
            return redirect()->route('admin.flights.index')->with('success', 'Flight created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to create flight'])->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $flight = DB::table('flights')->where('id', $id)->first();
            if (!$flight) {
                abort(404);
            }

            $cities = DB::table('cities')->orderBy('name')->get();
        } catch (\Exception $e) {
            $cities = collect([]);
        }

        return view('admin.flights.edit', compact('flight', 'cities'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'airline' => 'required|string|max:100',
            'flight_number' => 'required|string|max:20',
            'origin' => 'required|string|max:10',
            'destination' => 'required|string|max:10',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'duration' => 'required|string|max:20',
            'class' => 'required|in:Economy,Premium Economy,Business,First',
            'price' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:0',
        ]);

        try {
            DB::table('flights')->where('id', $id)->update($validated);
            return redirect()->route('admin.flights.index')->with('success', 'Flight updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to update flight'])->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('flights')->where('id', $id)->delete();
            return redirect()->route('admin.flights.index')->with('success', 'Flight deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.flights.index')->with('error', 'Failed to delete flight');
        }
    }
}

