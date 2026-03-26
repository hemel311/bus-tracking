@extends("admin.master")
@section('title')
    Edit busses||Bustrack
@endsection
@section('body')
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="page-heading my-4">
                <h1 class="page-titles">Edit Busses</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}"><i class="fa fa-home"></i></a></li>
                    <li class="breadcrumb-item">Edit Busses</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <a href="{{route('managebus')}}" class="btn btn-primary">Manage Busses</a>
                    <h2 class="text-center">Edit busses</h2>
                </div>
                <div class="card-body">
                    <form action="{{route('updateBus',['id'=>$bus->id])}}" method="post">
                        @csrf
                        <div class="card">
                            <div class="card-header bg-dark">
                                <h2 class="text-center text-light">Edit Buses</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Bus No</label>
                                    <div class="col-md-8">
                                        <input type="text" name="bus_no" class="form-control" value="{{$bus->bus_no}}" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Bus Name</label>
                                    <div class="col-md-8">
                                        <input type="text" name="bus_name" class="form-control" value="{{$bus->bus_name}}" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Bus Route</label>
                                    <div class="col-md-8">
                                        <select name="route_id" id="" class="form-control">
                                            <option value="{{$bus->route_id}}" selected>{{$bus->route->name}}</option>
                                            @foreach($routes as $route)
                                                <option value="{{$route->id}}">{{$route->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-8">
                                        <input type="submit" value="Update Bus" class="btn btn-outline-success">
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