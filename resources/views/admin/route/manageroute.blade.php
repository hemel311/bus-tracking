@extends("admin.master")
@section('title')
    Manage Route||Bus track
@endsection
@section('body')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Manage Route</h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                <tr>
                                    <th>Sl no</th>
                                    <th>Route Name</th>
                                    <th>Starting point</th>
                                    <th>End point</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($routes as $route)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$route->name}}</td>
                                        <td>{{$route->start_point}}</td>
                                        <td>{{$route->stop_point }}</td>
                                        <td>
                                            <a href="{{route('editroute',['id'=>$route->id])}}" class="btn btn-primary">Edit</a>
                                            <a href="{{route('deleteroute',['id'=>$route->id])}}" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th>Sl no</th>
                                    <th>Route Name</th>
                                    <th>Starting point</th>
                                    <th>End point</th>
                                    <th>Action</th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection