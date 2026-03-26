<?php

namespace App\Http\Controllers\admin\bus;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Route;
use Illuminate\Http\Request;

class BussController extends Controller
{
    public $route;
    public $bus;
    public function index()

    {
        $this->route=Route::all();
        return view('admin.busses.addbusses',['routes'=>$this->route]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'bus_no'=>'required',
            'bus_name'=>'required',
            'route_id'=>'required|exists:routes,id'
        ]);
        Bus::create([
           'bus_no'=>$request->bus_no,
            'bus_name'=>$request->bus_name,
            'route_id'=>$request->route_id
        ]);
        return redirect()->route('managebus')->with('success','Bus Added successfully!');
    }
    public function manageBus()
    {
        $this->bus=Bus::all();
        return view('admin.busses.managebusses',['busses'=>$this->bus]);
    }
 public function deletebus($id)
 {
     $this->bus=Bus::find($id);
     $this->bus->delete();
     return redirect()->route('managebus')->with('success','Bus deleted successfully');
 }
    public function editbus($id)
    {
        return view('admin.busses.editbus',['bus'=>Bus::find($id),
            'routes'=>Route::all()
            ]);
    }
    public function updateBus(Request $request, $id)
    {
        $request->validate([
            'bus_no'=>'required',
            'bus_name'=>'required',
            'route_id'=>'required|exists:routes,id'
        ]);

        $bus = Bus::findOrFail($id);

        $bus->update([
            'bus_no'        => $request->bus_no,
            'bus_name' => $request->bus_name,
            'route_id'  => $request->route_id,
        ]);

        return redirect()->route('managebus')->with('success', 'Bus updated successfully');
    }
}
