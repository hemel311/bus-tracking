@extends("admin.master")
@section('title')
    Manage Buses||Bus track
@endsection
@section('body')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Manage bus</h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                <tr>
                                    <th>Bus No</th>
                                    <th>Bus Name</th>
                                    <th>Route</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($busses as $bus)
                                <tr>
                                    <td>{{$bus->bus_no}}</td>
                                    <td>{{$bus->bus_name}}</td>
                                    <td>{{$bus->route->name ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{route('editbus',['id'=>$bus->id])}}" class="btn btn-primary">Edit</a>
                                        <a href="{{route('deletebus',['id'=>$bus->id])}}" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th>Bus No</th>
                                    <th>Bus Name</th>
                                    <th>Route</th>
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