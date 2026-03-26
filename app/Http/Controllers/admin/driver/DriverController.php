<?php

namespace App\Http\Controllers\admin\driver;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public $bus;
    public $driver;
    public function index()
    {
        $this->bus=Bus::all();
        return view('admin.driver.adddriver',['buses'=>$this->bus]);
    }
    public function store(Request $request)
    {

        $request->validate([
            'name'=>'required',
            'mobile'=>'required',
            'bus_id'=>'required|exists:buses,id',
            'password'=>'required',
            'status'=>'required'
        ]);
        Driver::create([
            'name'=>$request->name,
            'mobile'=>$request->mobile,
            'bus_id'=>$request->bus_id,
            'password'=>Hash::make($request->password),
            'status'=>$request->status
        ]);
        return redirect()->route('managedriver')->with('success','Driver Added Successfully');
    }
    public function manage()
    {
        $this->driver=Driver::all();
        return view('admin.driver.managedriver',['drivers'=>$this->driver]);
    }
    public function deletedriver($id)
    {
        $this->driver=Driver::find($id);
        $this->driver->delete();
        return redirect()->route('managedriver')->with('success','Driver deleted successfully');
    }
    public function editdriver($id)
    {
        return view('admin.driver.editdriver',['driver'=>Driver::find($id),
            'buses'=>Bus::all()
        ]);
    }
    public function updateDriver(Request $request, $id)
    {
        $request->validate([
            'name'=>'required',
            'mobile'=>'required',
            'bus_id'=>'required|exists:buses,id',
            'status'=>'required'
        ]);

        $driver = Driver::findOrFail($id);

        $driver->update([
            'name'=>$request->name,
            'mobile'=>$request->mobile,
            'bus_id'=>$request->bus_id,
            'status'=>$request->status
        ]);

        return redirect()->route('managedriver')->with('success', 'Driver updated successfully');
    }
}
