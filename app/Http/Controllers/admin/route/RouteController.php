<?php

namespace App\Http\Controllers\admin\route;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public $route;
    public function addroute()
    {
        return view('admin.route.addroute');
    }
    public function store(Request $request)
    {
        $request->validate([
           'name'=>'required|string|max:255',
           'start_point'=>'required|string|max:255',
           'stop_point'=>'required|string|max:255',

        ]);
        Route::create([
            'name'=>$request->name,
            'start_point'=>$request->start_point,
            'stop_point'=>$request->stop_point,
        ]);
        return redirect()->route('manageroute')->with('success',"Route Added Successfully");
    }
    public function manageroute()
    {
        $this->route=Route::all();
        return view('admin.route.manageroute',['routes'=>$this->route]);
    }
   public function deleteroute($id)
   {
       $this->route=Route::find($id);
       $this->route->delete();
       return redirect()->route('manageroute')->with('success','Route deleted successfully');
   }
   public function editroute($id)
   {
       return view('admin.route.editroute',['route'=>Route::find($id)]);
   }
    public function updateroute(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'start_point' => 'required|string|max:255',
            'stop_point'  => 'required|string|max:255',
        ]);

        $route = Route::findOrFail($id);

        $route->update([
            'name'        => $request->name,
            'start_point' => $request->start_point,
            'stop_point'  => $request->stop_point,
        ]);

        return redirect()->route('manageroute')->with('success', 'Route updated successfully');
    }


}
