@extends('layouts.app')
@section('mainsection')
@include('includes.navmain')
<div class="card w-50 mx-auto mt-3">
    <div class="card-header">
        Login
    </div>
    <div class="card-body">
        <form method="post" action="{{route('saveuser')}}">
            @csrf
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Name</label>
                <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="name">
                <p>
                    @error('name')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </p>
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email">
                <p>
                    @error('email')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </p>
            </div>

            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" class="form-control" id="exampleInputPassword1" name="password">
                <p>
                    @error('password')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </p>
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="exampleInputPassword1" name="password_confirmation">

            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection