<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            abort(403, 'Unauthorized');
        }
        return view('categories.create');
    }


    public function store(Request $request)
    {
         if (auth()->check() && auth()->user()->role === 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = new Category();
        $category->title = $request->title;
        $category->description = $request->description;
        $category->save();
        return redirect()->route('categories.index')->with('success', 'Category Created Successfully');
    }

    public function show(Category $category)
    {
        //
    }

    public function edit($id)
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            abort(403, 'Unauthorized');
        }

        $categories = Category::findOrFail($id);
        return view('categories.edit', compact('categories'));
    }

    public function update(Request $request,$id)
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = Category::findOrFail($id);
        $category->title = $request->title;
        $category->description = $request->description;
        $category->save();
        return redirect()->route('categories.index')->with('success', 'Category Updated Successfully');
    }

    public function destroy($id)
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            abort(403, 'Unauthorized');
        }

        $category = Category::findOrFail($id);

        if ($category->posts()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Category has posts and cannot be deleted.');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category Deleted Successfully');
    }
}
