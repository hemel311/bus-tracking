<?php

namespace App\Http\Controllers\admin\student;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Department;
use App\Models\Route;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public $students;
    public function index()
    {
        return view('admin.student.addstudent',['routes'=>Route::all(),
            'departments'=>Department::all(),
            'batches'=>Batch::all()
            ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string',
            'wnumber'       => 'required|string',
            'department_id' => 'required|exists:departments,id',
            'batch_id'      => 'required|exists:batches,id',
            'studentid'     => 'required|unique:students,studentid',
            'password'      => 'required|string',
            'route_id'      => 'required|exists:routes,id',
            'status'        => 'required|in:0,1',
        ]);
        
        Student::create(
        [
            'name' =>$request->name,
            'wnumber'=>$request->wnumber,
            'department_id'=>$request->department_id,
            'batch_id'=>$request->batch_id,
            'studentid'=>$request->studentid,
            'password'=>bcrypt($request->password),
            'route_id'=>$request->route_id,
            'status'=>$request->status
        ]

        );
        return redirect()->route('managestudent')->with('success',"Student Add successfully");
    }
    public function managestudent()
    {
        $this->students=Student::all();
        return view('admin.student.managestudent',['students'=>$this->students]);
    }
    public function deletestudent($id)
    {
        $this->students=Student::findorfail($id);
        $this->students->delete();
        return redirect()->route('managestudent')->with('success', 'Student deleted successfully');
    }
    public function editStudent($id)
    {
        $this->students=Student::findorfail($id);
        return view('admin.student.editstudent',['student'=>$this->students,
            'departments'=>Department::all(),
            'routes'=>Route::all(),
            'batches'=>Batch::all()
            ]);

    }
    public function updateStudent(Request $request, $id)
    {
        $request->validate([
            'name'          => 'required|string',
            'wnumber'          => 'required|string',
            'department_id' => 'required|exists:departments,id',
            'batch_id'      => 'required|exists:batches,id',
            'studentid' => 'required|unique:students,studentid,' . $id,
            'route_id'      => 'required|exists:routes,id',
            'status'        => 'required|in:0,1',
        ]);

        $this->students = Student::findOrFail($id);

        $this->students->update([
            'name' =>$request->name,
            'wnumber'=>$request->wnumber,
            'department_id'=>$request->department_id,
            'batch_id'=>$request->batch_id,
            'studentid'=>$request->studentid,
            'route_id'=>$request->route_id,
            'status'=>$request->status
        ]);

        return redirect()->route('managestudent')->with('success', 'Student updated successfully');
    }
}
