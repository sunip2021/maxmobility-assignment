@extends('layouts.app')
@section('mainsection')
@include('includes.navmain')
<div class="card w-50 mx-auto mt-3">
    <div class="card-header">
    Blog Details
    </div>
    <div class="card-body">
       <p><b>{{$post->article_name}}</b></p><br><br>
      <p>{{$post->description}}</p>
    </div>
</div>
@endsection