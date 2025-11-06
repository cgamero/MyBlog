<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\Category;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::OrderBy('id', 'desc')->paginate();
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|unique:posts|max:255',
            'extract' => 'required|string|max:255',
            'body' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $data['user_id'] = auth('web')->user()->id;

        Post::create($data);

        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Post created',
            'text'  =>  'Post created successfully'
        ]);

        return redirect()->route('admin.posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('admin.posts.edit', compact(['post','categories']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|unique:posts|max:255',
            'extract' => 'required|string|max:255',
            'body' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'user_id'   => 'required|exists:users,id',
        ]);

        $post->update($data);

        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Post edited',
            'text'  =>  'Post edited successfully',
            'showConfirmButton' => false,
            'timer' => 1500,
            'position' => 'top-end',
            'toast' => true,
            'timerProgressBar' => 1500
        ]);

        return redirect()->route('admin.posts.edit', $post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Post deleted',
            'text'  =>  'Post deleted successfully',
            'showConfirmButton' => false,
            'timer' => 1500,
            'position' => 'top-end',
            'toast' => true,
            'timerProgressBar' => 1500
        ]);

        return redirect()->route('admin.posts.index');
    }
}
