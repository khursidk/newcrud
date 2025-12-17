<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts=Post::all();
        return view('post.index',compact('posts'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
            'title'=>'required|max:255',
            'description'=>'required|max:255',
            'price'=>'required'
        ]);
        Post::create($validated);
  return redirect()
        ->route('post.index')
        ->with('success', 'Post created successfully!');    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('post.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {    
    return view('post.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated=$request->validate([
          'title'=>'required',
          'description'=>'required|max:255',
            'price'=>'required'
          ]
        );
         $post->update($validated);
         return redirect()
        ->route('post.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
    return redirect()->route('post.index');
    }
}
