<?php

namespace App\Http\Controllers\driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\DriverLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverWebController extends Controller
{
    public $driver;

    public function dashboard()
    {
        // Use driver guard
        $driver = Auth::guard('driver')->user();
        $bus = $driver->bus;

        if ($bus) {
            $bus->load(['route', 'schedules' => function ($q) {
                $q->where('is_active', 1);
            }]);
        }

        $activeSchedule = $bus ? $bus->schedules->first() : null;

        return view('driver.dashboard', compact('bus', 'activeSchedule'));
    }

    // Start or Stop Trip
    public function updateTripStatus(Request $request)
    {
        $driver = Auth::guard('driver')->user();
        $bus = $driver->bus;

        if (!$bus) {
            return response()->json(['success' => false, 'message' => 'No bus assigned.']);
        }

        $action = $request->input('action');

        if ($action === 'start') {
            // Start trip
            $bus->update(['trip_status' => 1]);
            return response()->json(['success' => true, 'message' => 'Trip started.']);
        }

        if ($action === 'stop') {
            // Stop trip
            $bus->update(['trip_status' => 0]);
            return response()->json(['success' => true, 'message' => 'Trip stopped.']);
        }

        return response()->json(['success' => false, 'message' => 'Invalid action.']);
    }

    // Save location (AJAX)
    public function updateLocation(Request $request)
    {
        $driver = Auth::guard('driver')->user();
        $bus = $driver->bus;

        if (!$bus || $bus->trip_status != 1) {
            return response()->json(['success' => false, 'message' => 'Trip not active.']);
        }

        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        DriverLocation::create([
            'driver_id' => $driver->id,
            'bus_id' => $driver->bus_id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return response()->json(['success' => true]);
    }

    // Fetch last location (AJAX) for student map
    public function getLocation($busId)
    {
        $bus = \App\Models\Bus::find($busId);

        if (!$bus || $bus->trip_status != 1) {
            return response()->json(['success' => false, 'message' => 'Trip not active.']);
        }

        $location = DriverLocation::where('bus_id', $busId)
            ->latest()
            ->first();

        return response()->json($location);
    }
}
