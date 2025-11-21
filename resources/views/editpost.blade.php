@extends('layouts.app')
@section('mainsection')
@include('includes.nav')
<div class="card w-50 mx-auto mt-3">
    <div class="card-header">
        Add New Post

    </div>
    <div class="card-body">
        <form method="post" action="{{route('post.update',$post->id)}}">
            @csrf
            @method('put')
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Article Name</label>
                <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="article_name" value="{{$post->article_name}}">
                <p>
                    @error('article_name')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </p>
            </div>
            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Description</label>
                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="description" >{{$post->description}}</textarea>
                 <p>
                    @error('description')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </p>
            </div>
             <div class="mb-3">
                 <select class="form-select" aria-label="Default select example" name="status">
                     <option selected value="1" 
                     @if($post->status==1)
                     selected
                     @endif
                     >Active</option>
                     <option value="0"
                      @if($post->status==0)
                     selected
                     @endif
                     >Inactive</option>
                    
                 </select>
             </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection