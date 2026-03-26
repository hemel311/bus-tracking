@extends("admin.master")
@section('title')
    Manage Driver||Bus track
@endsection
@section('body')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Manage Driver</h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                <tr>
                                    <th>Sl no</th>
                                    <th>Driver Name</th>
                                    <th>Driver Phone</th>
                                    <th>Assign bus</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($drivers as $driver)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$driver->name}}</td>
                                        <td>{{$driver->mobile}}</td>
                                        <td>{{$driver->bus->bus_name ?? 'N/A' }}</td>
                                        <td class="{{ $driver->status == 1 ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                            {{ $driver->status == 1 ? 'Active' : 'Inactive' }}
                                        </td>
                                        <td>
                                            <a href="{{route('editdriver',['id'=>$driver->id])}}" class="btn btn-primary">Edit</a>
                                            <a href="{{route('deletedriver',['id'=>$driver->id])}}" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th>Sl no</th>
                                    <th>Driver Name</th>
                                    <th>Driver Phone</th>
                                    <th>Assign bus</th>
                                    <th>Status</th>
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