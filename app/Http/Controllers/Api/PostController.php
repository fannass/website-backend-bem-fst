<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::published()->latest('published_at');
        
        // Filter by category (news or event)
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }
        
        // Pagination
        $posts = $query->paginate($request->get('per_page', 10));
        
        return response()->json([
            'success' => true,
            'data' => $posts
        ]);
    }
    
    public function show($slug)
    {
        $post = Post::published()->where('slug', $slug)->first();
        
        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $post
        ]);
    }
}
