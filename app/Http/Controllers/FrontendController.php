<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
       

        $posts = Post::where('status',1)
        ->paginate(4);
        $result = compact('posts');
        return view('index')->with($result);
    }
     public function show(string $id)
    {
 
        $post = Post::find($id);
        $result = compact('post');
        return view('showblog')->with($result);
    }

}
