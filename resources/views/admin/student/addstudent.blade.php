@extends("admin.master")
@section('title')
    Add Student||Bustrack
@endsection
@section('body')
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="page-heading my-4">
                <h1 class="page-titles">Add Student</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}"><i class="fa fa-home"></i></a></li>
                    <li class="breadcrumb-item">Add Student</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <a href="{{route('managestudent')}}" class="btn btn-primary">Manage Student</a>
                    <h2 class="text-center">Add Student</h2>
                </div>
                <div class="card-body">
                    <form action="{{route('createstudent')}}" method="post">
                        @csrf
                        @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                        <div class="card">
                            <div class="card-header bg-dark">
                                <h2 class="text-center text-light">Student Details</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Name</label>
                                    <div class="col-md-8">
                                        <input type="text" name="name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Whatsapp number</label>
                                    <div class="col-md-8">
                                        <input type="text" name="wnumber" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Department</label>
                                    <div class="col-md-8">
                                        <select name="department_id" id="" class="form-control">
                                            <option value="" Selected>Select a Department</option>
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
                                            <option value="" Selected>Select a Batch</option>
                                            @foreach($batches as $batch)
                                                <option value="{{$batch->id}}">{{$batch->batch}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Student Id</label>
                                    <div class="col-md-8">
                                        <input type="text" name="studentid" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Password</label>
                                    <div class="col-md-8">
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Bus Route</label>
                                    <div class="col-md-8">
                                        <select name="route_id" id="" class="form-control">
                                            <option value="" selected>Please select a route</option>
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
                                            <option value="1" selected>Active</option>
                                            <option value="0">In active</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-8">
                                        <input type="submit" value="Add Student" class="btn btn-outline-success">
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