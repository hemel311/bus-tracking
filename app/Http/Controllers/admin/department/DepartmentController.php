<?php

namespace App\Http\Controllers\admin\department;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public $department;
    public function index()
    {
        return view('admin.department.adddepartment');
    }
    public function store(Request $request)
    {
        $request->validate([
           'department'=>'required'
        ]);
        Department::create([
            'department'=>$request->department,
        ]);
        return redirect()->route('managedepartment')->with('success','Department Added Successfully');
    }
    public function manageDepartment()
    {
        $this->department=Department::all();
        return view('admin.department.managedepartment',['departments'=>$this->department]);
    }
    public function editDepartment($id)
    {
        return view('admin.department.editdepartment',['department'=>Department::find($id)]);
    }
    public function updateDepartment(Request $request,$id)
    {
        $request->validate([
            'department'=>'required'
        ]);
        $this->department=Department::findorfail($id);
        $this->department->update([
           'department'=>$request->department

        ]);
        return redirect()->route('managedepartment')->with('success','Department update successfully');
    }
    public function deleteDepartment($id)
    {
        $this->department=Department::findorfail($id);
        $this->department->delete();
        return redirect()->route('managedepartment')->with('success','Department Deleted successfully');
    }

}
