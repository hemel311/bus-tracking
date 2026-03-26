@extends("admin.master")
@section('title')
    Manage Students||Bus track
@endsection
@section('body')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Manage Students</h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                <tr>
                                    <th>Sl no</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Batch</th>
                                    <th>Id</th>
                                    <th>Route</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($students as $student)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$student->name}}</td>
                                        <td>{{$student->department->department}}</td>
                                        <td>{{$student->batch->batch}}</td>
                                        <td>{{$student->studentid}}</td>
                                        <td>{{$student->route->name}}</td>
                                        <td class="{{ $student->status == 1 ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                            {{ $student->status == 1 ? 'Active' : 'Inactive' }}
                                        </td>
                                        <td>
                                            <a href="{{route('editstudent',['id'=>$student->id])}}" class="btn btn-primary">Edit</a>
                                            <a href="{{route('deletestudent',['id'=>$student->id])}}" class="btn btn-danger" onclick="return confirm('Are you sure')">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th>Sl no</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Batch</th>
                                    <th>Id</th>
                                    <th>Route</th>
                                    <th>Status</th>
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