@extends("admin.master")
@section('title')
    Add Route||Bustrack
@endsection
@section('body')
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="page-heading my-4">
                <h1 class="page-titles">Add Route</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}"><i class="fa fa-home"></i></a></li>
                    <li class="breadcrumb-item">Add Route</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <a href="{{route('manageroute')}}" class="btn btn-primary">Manage Route</a>
                    <h2 class="text-center">Add Route</h2>
                </div>
                <div class="card-body">
                    <form action="{{route('createroute')}}" method="post">
                        @csrf
                        <div class="card">
                            <div class="card-header bg-dark">
                                <h2 class="text-center text-light">Route Details</h2>
                            </div>
                            <div class="card-body">
                                    <div class="form-group row">
                                        <label for="" class="col-form-label col-md-3">Route Name</label>
                                        <div class="col-md-8">
                                            <input type="text" name="name" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-form-label col-md-3">Starting Point</label>
                                        <div class="col-md-8">
                                            <input type="text" name="start_point" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-form-label col-md-3">Stop Point</label>
                                        <div class="col-md-8">
                                            <input type="text" name="stop_point" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-8">
                                            <input type="submit" value="Add Route" class="btn btn-outline-success">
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