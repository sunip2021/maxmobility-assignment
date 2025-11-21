@extends('layouts.app')
@section('mainsection')
@include('includes.nav')
 @if(session('successmsg'))
      <div class="alert alert-success">{{ session('successmsg')}}</div>
      @endif
<div class="card w-80 mx-auto mt-3">
    <div class="card-header">
    Blog List 
    <a href="{{route('post.create')}}" class="btn btn-success float-end">Add New</a>
    </div>
    <div class="card-body">
         <table class="table table-bordered table-striped">
        <thead>
            <tr>
               
                <th>Article Name</th>
               
                <th >Created At</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($posts as $post)
                <tr>
                   
                    <td>{{ $post->article_name }}</td>
                  
                    <td>{{ $post->created_at->format('d M Y') }}</td>
                    <td>
                        @if($post->status==1)
                        Active
                        @else
                        Inactive
                        @endif
                    </td>
                    <td>
                         <form action="{{route('post.destroy',$post->id)}}" method="post">
                            @csrf
                  <a href="{{route('post.edit',$post->id)}}" class="btn btn-primary">Edit</a>
                  <a href="{{route('post.show',$post->id)}}" class="btn btn-info">Show</a>
                    @method('delete')
                    <button class="btn btn-danger">Delete</button>
                  </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
     <div class="d-flex justify-content-center">
        {{ $posts->links('pagination::bootstrap-5') }}
    </div>
    </div>
</div>
@endsection