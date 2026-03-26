<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard.dashboard');
    }
    public function login()
    {
        return view('admin.login.login');
    }
    public function adminLogin(Request $request)
    {
        $check=$request->all();
        if(Auth::guard('admin')->attempt(['email'=>$check['email'],'password'=>$check['password']]))
        {
            return redirect()->route('admin.dashboard')->with('success',"Welcome Admin");
        }
        else{
            return back()->with('error',"User Name or Password Wrong");
        }
    }
    public function AdminLogout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('login_from')->with('success',"Logout Successfully");
    }
}
