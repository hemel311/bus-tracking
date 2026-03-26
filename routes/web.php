<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\bus\BussController;
use App\Http\Controllers\admin\route\RouteController;
use App\Http\Controllers\admin\driver\DriverController as AdminDriverController;
use App\Http\Controllers\studentstaff\StudentstaffController as LoginController;
use App\Http\Controllers\driver\DriverController;
use App\Http\Controllers\admin\department\DepartmentController;
use App\Http\Controllers\admin\batch\BatchController;
use App\Http\Controllers\admin\student\StudentController as AdminStudentController;
use App\Http\Controllers\student\StudentController;
use App\Http\Controllers\admin\schedule\ScheduleController;
use App\Http\Controllers\driver\DriverWebController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Default login page for students and drivers
Route::get('/', [LoginController::class, 'loginpage'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');

// Logout route for students and drivers
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard for default authenticated users
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =============================
// Admin Routes
// =============================
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('login_from');
    Route::post('/login', [AdminController::class, 'adminLogin'])->name('admin.login');
    Route::get('/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout')->middleware('admin');

    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // Bus routes
        Route::get('/addbus', [BussController::class, 'index'])->name('addbus');
        Route::post('/create-bus', [BussController::class, 'store'])->name('createbus');
        Route::get('/manage-bus', [BussController::class, 'manageBus'])->name('managebus');
        Route::get('/delete-bus/{id}', [BussController::class, 'deletebus'])->name('deletebus');
        Route::get('/edit-bus/{id}', [BussController::class, 'editbus'])->name('editbus');
        Route::post('/update-bus/{id}', [BussController::class, 'updateBus'])->name('updateBus');

        // Route routes
        Route::get('/addroute', [RouteController::class, 'addroute'])->name('addroute');
        Route::post('/create-route', [RouteController::class, 'store'])->name('createroute');
        Route::get('/manage-route', [RouteController::class, 'manageroute'])->name('manageroute');
        Route::get('/delete-route/{id}', [RouteController::class, 'deleteroute'])->name('deleteroute');
        Route::get('/edit-route/{id}', [RouteController::class, 'editroute'])->name('editroute');
        Route::post('/update-route/{id}', [RouteController::class, 'updateroute'])->name('updateroute');

        // Driver routes
        Route::get('/add-driver', [AdminDriverController::class, 'index'])->name('adddriver');
        Route::post('/create-driver', [AdminDriverController::class, 'store'])->name('createdriver');
        Route::get('/manage-driver', [AdminDriverController::class, 'manage'])->name('managedriver');
        Route::get('/delete-driver/{id}', [AdminDriverController::class, 'deletedriver'])->name('deletedriver');
        Route::get('/edit-driver/{id}', [AdminDriverController::class, 'editdriver'])->name('editdriver');
        Route::post('/update-driver/{id}', [AdminDriverController::class, 'updateDriver'])->name('updateDriver');

        // Department routes
        Route::get('/add-department', [DepartmentController::class, 'index'])->name('adddepartment');
        Route::post('/create-department', [DepartmentController::class, 'store'])->name('createdepartment');
        Route::get('/manage-department', [DepartmentController::class, 'managedepartment'])->name('managedepartment');
        Route::get('/edit-department/{id}', [DepartmentController::class, 'editDepartment'])->name('editDepartment');
        Route::post('/update-department/{id}', [DepartmentController::class, 'updateDepartment'])->name('updateDepartment');
        Route::get('/delete-department/{id}', [DepartmentController::class, 'deleteDepartment'])->name('deleteDepartment');

        // Batch routes
        Route::get('/add-batch', [BatchController::class, 'index'])->name('addbatch');
        Route::post('/create-batch', [BatchController::class, 'store'])->name('createbatch');
        Route::get('/manage-batch', [BatchController::class, 'managebatch'])->name('managebatch');
        Route::get('/delete-batch/{id}', [BatchController::class, 'deletebatch'])->name('deletebatch');
        Route::get('/edit-batch/{id}', [BatchController::class, 'editBatch'])->name('editbatch');

        // Student routes
        Route::get('/add-student', [AdminStudentController::class, 'index'])->name('addstudent');
        Route::post('/create-student', [AdminStudentController::class, 'store'])->name('createstudent');
        Route::get('/manage-student', [AdminStudentController::class, 'managestudent'])->name('managestudent');
        Route::get('/delete-student/{id}', [AdminStudentController::class, 'deletestudent'])->name('deletestudent');
        Route::get('/edit-student/{id}', [AdminStudentController::class, 'editStudent'])->name('editstudent');
        Route::post('/update-student/{id}', [AdminStudentController::class, 'updateStudent'])->name('updateStudent');

        //bus schedule route
        Route::get('/schedule',[ScheduleController::class,'index'])->name('schedule');
        Route::post('/schedule/{bus}/update',[ScheduleController::class,'update'])->name('schedules.update');
    });

});

// =============================
// Student Routes
// =============================
Route::prefix('student')->middleware('student')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/bus/{busId}/location', [StudentController::class, 'getBusLocation'])->name('bus.location');
});

// =============================
// Driver Routes
// =============================
Route::prefix('driver')->middleware('driver')->group(function () {
    Route::get('/dashboard', [DriverWebController::class, 'dashboard'])->name('driver.dashboard');

    // Start/Stop trip
    Route::post('/trip/status', [DriverWebController::class, 'updateTripStatus'])->name('driver.trip.status');

    // Update location
    Route::post('/trip/location', [DriverWebController::class, 'updateLocation'])->name('driver.location.update');

    // Logout (you may need to handle this in DriverWebController)
    Route::post('/logout', [LoginController::class, 'logout'])->name('driver.logout');});

require __DIR__ . '/auth.php';
