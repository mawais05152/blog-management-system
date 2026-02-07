<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PostApiController extends Controller
{
    public function index()
    {
        $posts = Post::with('category','user')->get();
        return response()->json(['status' => true,'data' => $posts],200);
    }

    public function show($id)
    {
        $post = Post::select('id', 'user_id', 'category_id', 'title', 'content', 'image')->with(['category:id,title','user:id,name,email,role'])->find($id);
        if (!$post) {
            return response()->json(['status' => false,'message' => 'Post not found'], 404);
        }
        return response()->json(['status' => true,'data' => $post]);
    }
}
