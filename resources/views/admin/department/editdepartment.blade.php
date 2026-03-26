@extends("admin.master")
@section('title')
    Edit Department||Bustrack
@endsection
@section('body')
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="page-heading my-4">
                <h1 class="page-titles">Edit Department</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}"><i class="fa fa-home"></i></a></li>
                    <li class="breadcrumb-item">Edit Department</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <a href="{{route('managedepartment')}}" class="btn btn-primary">Manage Department</a>
                    <h2 class="text-center">Edit Department</h2>
                </div>
                <div class="card-body">
                    <form action="{{route('updateDepartment',['id'=>$department->id])}}" method="post">
                        @csrf
                        <div class="card">
                            <div class="card-header bg-dark">
                                <h2 class="text-center text-light">Edit department</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Department Name</label>
                                    <div class="col-md-8">
                                        <input type="text" name="department" class="form-control" value="{{$department->department}}" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-8">
                                        <input type="submit" value="Update Department" class="btn btn-outline-success">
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