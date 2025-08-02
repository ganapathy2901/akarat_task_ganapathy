<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{

    public function __construct()
    {
        $screen = "blogs";
        $authPaths = [];
    }
    public function index(Request $request)
    {
        $query = Blog::query();

        // Paginate with query string preserved
        $items = $query->paginate(20)->withQueryString();

        return view('blogs.list', compact('items'));
    }
    public function welcome()
    {
        $publishedContents = Blog::where('is_published', true)->get();
        return view('login', compact('publishedContents'));
    }
    public function edit($id)
    {
        $blogs = Blog::where('id', $id)->first();
        return view('blogs.form', ['blogs' => $blogs]);
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:1024', // 1MB max size
        ]);

        $blog = Blog::findOrFail($id);
        $blog->title = $validated['title'];
        $blog->description = $validated['description'];
        $blog->is_pending = $request->status === 'pending' ? 1 : 0;
        $blog->is_published = $request->status === 'published' ? 1 : 0;
        $blog->is_rejected = $request->status === 'rejected' ? 1 : 0;

        // Handle image upload if a new image is provided
        if ($request->hasFile('image')) {
            // Optional: Delete old image file if exists
            if ($blog->image && \Storage::disk('public')->exists($blog->image)) {
                \Storage::disk('public')->delete($blog->image);
            }

            $imagePath = $request->file('image')->store('blog_images', 'public');
            $blog->image = $imagePath;
        }

        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully!');
    }
}
