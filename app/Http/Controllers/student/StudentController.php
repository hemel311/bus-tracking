<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Bus;
use App\Models\Driver;
use App\Models\DriverLocation;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = Auth::guard('student')->user(); // student guard
        $routeId = $student->route_id; // student's route

        // Get buses with active schedules
        $buses = Bus::with(['schedules' => function($q) {
            $q->where('is_active', 1);
        }])
            ->where('route_id', $routeId)
            ->get();

        // Attach driver to each bus
        foreach ($buses as $bus) {
            $bus->driver = Driver::where('bus_id', $bus->id)->first();
        }

        // Only keep buses that have active schedules
        $buses = $buses->filter(function($bus) {
            return $bus->schedules->isNotEmpty();
        });

        return view('student.dashboard', compact('student', 'buses'));
    }

    // Fetch latest location for a bus
    public function getBusLocation($busId)
    {
        $location = DriverLocation::where('bus_id', $busId)
            ->latest()
            ->first();

        return response()->json($location);
    }
}
