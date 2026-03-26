@extends("admin.master")
@section('title')
    Edit students||Bustrack
@endsection
@section('body')
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="page-heading my-4">
                <h1 class="page-titles">Edit Student</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}"><i class="fa fa-home"></i></a></li>
                    <li class="breadcrumb-item">Edit Student</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <a href="{{route('managestudent')}}" class="btn btn-primary">Manage Student</a>
                    <h2 class="text-center">Edit Student</h2>
                </div>
                <div class="card-body">
                    <form action="{{route('updateStudent',['id'=>$student->id])}}" method="post">
                        @csrf
                        <div class="card">
                            <div class="card-header bg-dark">
                                <h2 class="text-center text-light">Student Details</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Name</label>
                                    <div class="col-md-8">
                                        <input type="text" name="name" class="form-control" value="{{$student->name}}" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Whats app number</label>
                                    <div class="col-md-8">
                                        <input type="text" name="wnumber" class="form-control" value="{{$student->wnumber}}" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Department</label>
                                    <div class="col-md-8">
                                        <select name="department_id" id="" class="form-control">
                                            <option value="{{$student->department_id}}" selected>{{$student->department->department}}</option>
                                            @foreach($departments as $department)
                                                <option value="{{$department->id}}">{{$department->department}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Batch</label>
                                    <div class="col-md-8">
                                        <select name="batch_id" id="" class="form-control">
                                            <option value="{{$student->batch_id}}" Selected>{{$student->batch->batch}}</option>
                                            @foreach($batches as $batch)
                                                <option value="{{$batch->id}}">{{$batch->batch}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Student Id</label>
                                    <div class="col-md-8">
                                        <input type="text" name="studentid" class="form-control" value="{{$student->studentid}}" required>
                                    </div>
                                </div>
                                {{--<div class="form-group row">--}}
                                    {{--<label for="" class="col-form-label col-md-3">Password</label>--}}
                                    {{--<div class="col-md-8">--}}
                                        {{--<input type="password" name="password" class="form-control" required>--}}
                                    {{--</div>--}}
                                {{--</div>--}}
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Bus Route</label>
                                    <div class="col-md-8">
                                        <select name="route_id" id="" class="form-control">
                                            <option value="{{$student->route_id}}" selected>{{$student->route->name}}</option>
                                            @foreach($routes as $route)
                                                <option value="{{$route->id}}">{{$route->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Status</label>
                                    <div class="col-md-8">
                                        <select name="status" id="" class="form-control">
                                            <option value="{{$student->status}}" selected>{{$student->status==1?'active':'inactive'}}</option>
                                            <option value="1">Active</option>
                                            <option value="0">In active</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-8">
                                        <input type="submit" value="Update student" class="btn btn-outline-success">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection