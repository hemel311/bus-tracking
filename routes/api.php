<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Driver;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\driver\DriverController;

// DRIVER LOGIN
Route::post('/driver/login', function (Request $request) {
    $request->validate([
        'mobile' => 'required',
        'password' => 'required'
    ]);

    $driver = Driver::where('mobile', $request->mobile)->first();

    if (!$driver || !Hash::check($request->password, $driver->password)) {
        return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
    }

    $token = $driver->createToken('driver-token')->plainTextToken;

    return response()->json([
        'success' => true,
        'token' => $token,
        'driver' => $driver
    ]);
});

// PROTECTED DRIVER ROUTES
Route::middleware('auth:sanctum')->prefix('driver')->group(function () {
    Route::get('/dashboard', [DriverController::class, 'dashboard']);
    Route::post('/location/update', [DriverController::class, 'updateLocation']);
    Route::get('/location/{bus}', [DriverController::class, 'getLocation']);
    Route::post('/trip/status', [DriverController::class, 'updateTripStatus']);
});
