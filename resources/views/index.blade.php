@extends('layouts.app')
@section('title', 'Home Page')
@section('mainsection')
@include('includes.navmain')



        <div class="container my-4">

            <h2 class="mb-4 text-center">Blog Posts</h2>

            <div class="row">

                @forelse($posts as $post)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">

                        <div class="card-body">
                            <h5 class="card-title">{{ $post->article_name }}</h5>

                            <p class="card-text">
                                {{ Str::limit($post->description, 150) }}
                            </p>

                            <a href="{{ route('frontend.show', $post->id) }}" class="btn btn-primary btn-sm">
                                Read More
                            </a>
                        </div>

                        <div class="card-footer text-muted small">
                            Posted on: {{ $post->created_at->format('d M, Y') }}
                        </div>

                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <h5>No posts available</h5>
                </div>
                @endforelse

            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        </div>
 
    @endsection