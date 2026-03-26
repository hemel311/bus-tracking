<?php

namespace App\Http\Controllers\studentstaff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\Driver;

class StudentstaffController extends Controller
{
    public function loginpage()
    {
        return view('studentstaff.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identity' => 'required',
            'password' => 'required',
        ]);

        $identity = $request->input('identity');
        $password = $request->input('password');

        // 🔹 Debug Student login
        $student = Student::where('studentid', $identity)->first();
        if ($student) {
            $passwordMatch = Hash::check($password, $student->password);
            // dd('Student found', $student, 'Password match?', $passwordMatch);
        } else {
            // dd('No student found with studentid: ' . $identity);
        }

        // Try Student login
        if (Auth::guard('student')->attempt(['studentid' => $identity, 'password' => $password])) {
            $student = Auth::guard('student')->user();

            // Check if student is active
            if ($student->status == 0) {
                Auth::guard('student')->logout();
                return back()->with('error', "Sorry, you are not active. Please contact the admin.");
            }

            return redirect()->route('student.dashboard')
                ->with('success', "Welcome " . $student->name);
        }

        // 🔹 Debug Driver login
        $driver = Driver::where('mobile', $identity)->first();
        if ($driver) {
            $passwordMatch = Hash::check($password, $driver->password);
            // dd('Driver found', $driver, 'Password match?', $passwordMatch);
        } else {
            // dd('No driver found with mobile: ' . $identity);
        }

        // Try Driver login
        if (Auth::guard('driver')->attempt(['mobile' => $identity, 'password' => $password])) {
            $driver = Auth::guard('driver')->user();

            if ($driver->status == 0) {
                Auth::guard('driver')->logout();
                return back()->with('error', "Sorry, you are not active. Please contact the admin.");
            }

            return redirect()->route('driver.dashboard')
                ->with('success', "Welcome " . $driver->name);
        }

        // If neither worked
        return back()->with('error', "Invalid credentials.");
    }
    public function logout(Request $request)
    {
        // Check if student is logged in
        if (Auth::guard('student')->check()) {
            Auth::guard('student')->logout();
        }

        // Check if driver is logged in
        if (Auth::guard('driver')->check()) {
            Auth::guard('driver')->logout();
        }

        // Invalidate the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to login page
        return redirect()->route('login.form')->with('success', 'You have been logged out successfully.');
    }
}
