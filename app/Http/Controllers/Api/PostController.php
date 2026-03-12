<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->get();
        return response()->json([
            'status' => true,
            'data' => $posts
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $post = Post::create($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Post created successfully',
            'data' => $post
        ],201);
    }
    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post->increment('views');

        return response()->json([
            'status' => true,
            'data' => $post
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
      public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Post updated successfully',
            'data' => $post->fresh()
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json([
            'status' => true,
            'message' => 'Post deleted successfully'
        ],200);

    }
}
