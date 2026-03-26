@extends('admin.master')
@section('title')
    Edit driver||Bus track
@endsection

@section('body')
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="page-heading my-4">
                <h1 class="page-titles">Edit Driver</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}"><i class="fa fa-home"></i></a></li>
                    <li class="breadcrumb-item">Edit Driver</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <a href="{{route('managedriver')}}" class="btn btn-primary">Manage Driver</a>
                    <h2 class="text-center">Edit Driver</h2>
                </div>
                <div class="card-body">
                    <form action="{{route('updateDriver',['id'=>$driver->id])}}" method="post">
                        @csrf
                        <div class="card">
                            <div class="card-header bg-dark">
                                <h2 class="text-center text-light">Driver Details</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Driver Name</label>
                                    <div class="col-md-8">
                                        <input type="text" name="name" class="form-control" value="{{$driver->name}}" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Driver Mobile</label>
                                    <div class="col-md-8">
                                        <input type="text" name="mobile" class="form-control" value="{{$driver->mobile}}" required>
                                    </div>
                                </div>
                                {{--<div class="form-group row">--}}
                                    {{--<label for="" class="col-form-label col-md-3">Password</label>--}}
                                    {{--<div class="col-md-8">--}}
                                        {{--<input type="password" name="password" class="form-control" required>--}}
                                    {{--</div>--}}
                                {{--</div>--}}
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Bus</label>
                                    <div class="col-md-8">
                                        <select name="bus_id" id="" class="form-control" required>
                                            <option value="{{$driver->bus_id}}" selected>{{$driver->bus->bus_name}}</option>
                                            @foreach($buses as $bus)
                                                <option value="{{$bus->id}}">{{$bus->bus_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-form-label col-md-3">Status</label>
                                    <div class="col-md-8">
                                        <select name="status" id="" class="form-control">
                                            <option value="{{$driver->status}}" selected>{{$driver->status==1?'active':'inactive'}}</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-8">
                                        <input type="submit" value="Update Driver" class="btn btn-outline-success">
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