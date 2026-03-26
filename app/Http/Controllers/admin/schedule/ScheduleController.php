<?php

namespace App\Http\Controllers\admin\schedule;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Student; // Assuming you have a Student model with phone numbers
use Illuminate\Http\Request;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class ScheduleController extends Controller
{
    public function index()
    {
        // load buses with route and schedules
        $buses = Bus::with('route', 'schedules')->get();

        // ensure every bus has a schedule row (inactive by default)
        foreach ($buses as $bus) {
            if ($bus->schedules->isEmpty()) {
                $bus->schedules()->create([
                    'departure_time' => null,
                    'is_active' => 0,
                ]);
                // reload relation
                $bus->load('schedules');
            }
        }

        return view('admin.schedule.schedule', compact('buses'));
    }

    public function update(Request $request, $busId)
    {
        $bus = Bus::findOrFail($busId);

        // get or create schedule
        $schedule = $bus->schedules()->first();
        if (!$schedule) {
            $schedule = $bus->schedules()->create([
                'departure_time' => null,
                'is_active' => 0,
            ]);
        }

        $action = $request->input('action');

        if ($action === 'activate') {
            // Only validate if departure_time is empty
            if (!$schedule->departure_time) {
                $request->validate([
                    'departure_time' => 'required|date_format:H:i',
                ]);
                $schedule->departure_time = $request->departure_time;
            }

            $schedule->is_active = 1;
            $schedule->save();

            // ✅ Send WhatsApp notification to all students
            $this->sendWhatsappNotification($bus, $schedule);

            return redirect()->back()->with('success', 'Schedule activated & WhatsApp notification sent.');
        }

        if ($action === 'deactivate') {
            $schedule->is_active = 0;
            $schedule->save();

            return redirect()->back()->with('success', 'Schedule deactivated.');
        }

        // Update departure time without changing active status
        if ($request->has('departure_time') && $action === 'save') {
            $schedule->departure_time = $request->departure_time;
            $schedule->save();
            return redirect()->back()->with('success', 'Departure time updated.');
        }

        return redirect()->back()->with('error', 'Invalid action.');
    }

    private function sendWhatsappNotification($bus, $schedule)
    {
        $sid    = env('TWILIO_SID');
        $token  = env('TWILIO_AUTH_TOKEN');
        $from   = 'whatsapp:+14155238886'; // e.g. whatsapp:+14155238886

        $client = new Client($sid, $token);

        // ✅ Only students who belong to the same route as the bus
        $students = Student::where('route_id', $bus->route_id)->get();

        foreach ($students as $student) {
            try {
                $driverNumber = $bus->driver->mobile ?? 'N/A';
                $message = "🚌 প্রিয় শিক্ষার্থী,\n"
                    . "আগামীকাল {$schedule->departure_time} সময়ে {$bus->bus_name} বাসটি {$bus->route->starting_point} থেকে ছেড়ে আসবে।\n"
                    . "ড্রাইভারের নাম্বার: {$driverNumber}";

                $client->messages->create(
                    "whatsapp:+8801404542968" , // student's WhatsApp number
                    [
                        "from" => $from,
                        "body" => $message
                    ]
                );
            } catch (\Exception $e) {
                Log::error("WhatsApp send failed to {$student->wnumber}: " . $e->getMessage());
            }
        }
    }

}

