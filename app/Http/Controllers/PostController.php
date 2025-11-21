<?php

namespace App\Http\Controllers;

use App\Models\Post;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = auth()->user()->id;

        $posts = Post::where('user_id', $userId)

            ->paginate(4);
        $result = compact('posts');
        return view('dashboard')->with($result);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('newpost');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userId = auth()->user()->id;
        $validator = Validator::make($request->all(), [
            'article_name' => 'required',
            'description' => 'required',


        ]);
        if ($validator->fails()) {

            return redirect()->route('post.store')
                ->withErrors($validator)
                ->withInput();
        } else {
            $data['article_name'] = $request->article_name;
            $data['description'] = $request->description;
            $data['status'] = $request->status;
            $data['user_id'] =  $userId;


            Post::create($data);
            return redirect()->route('post.index')->with('successmsg', 'New Post Successfully Added');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);
        $result = compact('post');
        return view('showblog')->with($result);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::find($id);
        $result = compact('post');
        return view('editpost')->with($result);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $userId = auth()->user()->id;
        $validator = Validator::make($request->all(), [
            'article_name' => 'required',
            'description' => 'required',


        ]);
        if ($validator->fails()) {

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $data['article_name'] = $request->article_name;
            $data['description'] = $request->description;
            $data['status'] = $request->status;
            $data['user_id'] =  $userId;


            $post = Post::find($id);
            $post->update($data);
            return redirect()->route('post.index')->with('successmsg', 'Post Updated Successfully');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $query = Post::where('id', $id)
            ->delete();
        return redirect()->route("post.index")->with('successmsg', 'Successfully Deleted');;
    }
}
