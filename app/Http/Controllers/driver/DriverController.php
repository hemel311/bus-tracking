<?php

namespace App\Http\Controllers\driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Bus;
use App\Models\DriverLocation;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    /**
     * Driver Dashboard info (API)
     */
    public function dashboard(Request $request)
    {
        $driver = $request->user(); // Sanctum authenticated driver
        if (!$driver) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $bus = $driver->bus; // bus assigned to this driver
        $activeSchedule = null;

        if ($bus) {
            // Load bus + route + active schedule
            $bus->load('route');
            $activeSchedule = $bus->schedules()->where('is_active', 1)->first();
        }

        return response()->json([
            'success' => true,
            'driver' => $driver,
            'bus' => $bus,
            'activeSchedule' => $activeSchedule,
            'message' => $activeSchedule
                ? 'Active schedule found'
                : 'No active schedule for this bus'
        ]);
    }

    /**
     * Start or Stop Trip
     */
    public function updateTripStatus(Request $request)
    {
        $driver = $request->user();
        if (!$driver) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $bus = $driver->bus;
        if (!$bus) {
            return response()->json(['success' => false, 'message' => 'No bus assigned'], 404);
        }

        $request->validate([
            'action' => 'required|in:start,stop',
        ]);

        $action = $request->input('action');

        // Check if bus has active schedule
        $activeSchedule = $bus->schedules()->where('is_active', 1)->first();
        if (!$activeSchedule) {
            return response()->json(['success' => false, 'message' => 'No active schedule for this bus'], 400);
        }

        if ($action === 'start') {
            $bus->update(['trip_status' => 1]);
            return response()->json([
                'success' => true,
                'message' => 'Trip started. Location sending enabled.'
            ]);
        }

        if ($action === 'stop') {
            $bus->update(['trip_status' => 0]);
            return response()->json([
                'success' => true,
                'message' => 'Trip stopped. Location sending disabled.'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid action'], 400);
    }

    /**
     * Update Driver Location (AJAX)
     */
    public function updateLocation(Request $request)
    {
        $driver = $request->user();
        if (!$driver) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $bus = $driver->bus;
        if (!$bus) {
            return response()->json(['success' => false, 'message' => 'No bus assigned']);
        }

        // Check trip & schedule
        $activeSchedule = $bus->schedules()->where('is_active', 1)->first();
        if (!$activeSchedule || $bus->trip_status != 1) {
            return response()->json(['success' => false, 'message' => 'Trip not active.']);
        }

        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Store or update location
        DriverLocation::create([
    'driver_id' => $driver->id,
    'bus_id' => $bus->id,
    'latitude' => $request->latitude,
    'longitude' => $request->longitude,
    'active_status' => 1
]);

        return response()->json(['success' => true, 'message' => 'Location updated.']);
    }

    /**
     * Get last location of a bus (for students)
     */
    public function getLocation($busId)
    {
        $bus = Bus::find($busId);
        if (!$bus) {
            return response()->json(['success' => false, 'message' => 'Bus not found']);
        }

        // Check trip & schedule
        $activeSchedule = $bus->schedules()->where('is_active', 1)->first();
        if (!$activeSchedule || $bus->trip_status != 1) {
            return response()->json(['success' => false, 'message' => 'Trip not active.']);
        }

        $location = DriverLocation::where('bus_id', $busId)
            ->latest()
            ->first();

        if (!$location) return response()->json(['success' => false, 'message' => 'No location found.']);

        return response()->json(['success' => true, 'location' => $location]);
    }
}
