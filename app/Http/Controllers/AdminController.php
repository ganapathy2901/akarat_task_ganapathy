<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public $viewDir = 'admin.';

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

        return view('admin.index', compact('items'));
    }

    public function create()
    {
        return view('admin.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ]);

        $blog = new Blog();
        $blog->title = $validated['title'];
        $blog->description = $validated['description'];
        $blog->is_pending = $request->status === 'pending'? 1 : 0;
        $blog->is_published = $request->status == 'published'? 1 : 0;
        $blog->is_rejected = $request->status == 'rejected'? 1 : 0;


        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blog_images', 'public');
            $blog->image = $imagePath;
        }

        $blog->save();

        return redirect()->route('admin.index')->with('success', 'Blog created successfully!');
    }
    public function edit($id)
    {
         $blogs = Blog::where('id', $id)->first();
        return view('admin.form', ['blogs' => $blogs]);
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

        return redirect()->route('admin.index')->with('success', 'Blog updated successfully!');
    }
    public function destroy($id)
    {
        $blogs = Blog::findOrFail($id);
        $blogs->delete();

        return redirect()->route('admin.index')->with('success', 'Blogs deleted successfully.');
    }
}
