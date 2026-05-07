<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PostService;

class PostController extends Controller
{
    public function store(Request $request, PostService $service)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'is_published' => 'boolean'
        ]);

        $post = $service->createPost($data);

        return response()->json([
            'message' => 'Post created',
            'data' => $post
        ], 201);
    }
}
