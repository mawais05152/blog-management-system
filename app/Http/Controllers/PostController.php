<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function index()
    {
        $posts = Post::with(['category', 'user'])->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $users = User::select('id', 'name')->get();
        $categories = Category::select('id', 'title')->get();
        return view('posts.create', compact('users', 'categories'));
    }

    public function store(Request $request)
    {
       $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'user_id'     => 'required|exists:users,id',
            'content'     => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $post = new Post();
        $post->title       = $request->title;
        $post->category_id = $request->category_id;
        $post->user_id = $request->user_id;
        $post->content     = $request->content;
        $post->user_id     = $request->user_id;
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->storeAs('posts', $imageName, 'public');
            $post->image = $imageName;
        }
        $post->save();
        return redirect()->route('posts.index')->with('success', 'Post Created Successfully');
    }

    public function show(Post $post)
    {
        //
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $users = User::select('id', 'name')->get();
        $categories = Category::select('id', 'title')->get();
        return view('posts.edit', compact('post', 'users', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'user_id'     => 'required|exists:users,id',
            'content'     => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $post = Post::findOrFail($id);
        $post->title       = $request->title;
        $post->category_id = $request->category_id;
        $post->user_id     = $request->user_id;
        $post->content     = $request->content;
        if ($request->hasFile('image')) {
            if ($post->image && Storage::disk('public')->exists('posts/'.$post->image)) {
                Storage::disk('public')->delete('posts/'.$post->image);
            }
            $imageName = time().'.'.$request->image->extension();
            $request->image->storeAs('posts', $imageName, 'public');
            $post->image = $imageName;
        }
        $post->save();
        return redirect()->route('posts.index')->with('success', 'Post Updated Successfully');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if ($post->image && Storage::disk('public')->exists('posts/'.$post->image)) {
            Storage::disk('public')->delete('posts/'.$post->image);
        }
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post Deleted Successfully');
    }
}
