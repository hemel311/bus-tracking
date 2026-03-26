<?php

namespace App\Http\Controllers\admin\batch;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public $batch;
    public function index()
    {
        return view('admin.batch.addbatch');
    }
    public function store(Request $request)
    {
        $request->validate([
            'batch'=>'required'
        ]);
        Batch::create([
            'batch'=>$request->batch,
        ]);
        return redirect()->route('managebatch')->with('success','Batch Added Successfully');
    }
    public function managebatch()
    {
        $this->batch=Batch::all();
        return view('admin.batch.managebatch',['batches'=>$this->batch]);
    }
    public function deletebatch($id)
    {
        $this->batch=Batch::findorfail($id);
        $this->batch->delete();
        return redirect()->route('managebatch')->with('success','Batch Deleted successfully');
    }
    public function editBatch($id)
    {
        return view('admin.batch.editbatch',['batch'=>Batch::find($id)]);
    }
}
