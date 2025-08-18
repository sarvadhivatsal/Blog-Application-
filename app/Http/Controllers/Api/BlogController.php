<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    protected function addImageUrl($blog)
    {
        if ($blog->image) {
            $blog->image = url('storage/blogs/' . $blog->image);
        }
        return $blog;
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->storeAs('public/blogs', $imageName);
        }

        $blog = Blog::create([
            'title'       => $request->title,
            'content'     => $request->content,
            'image'       => $imageName,
            'register_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Blog created successfully',
            'blog'    => $this->addImageUrl($blog)
        ], 201);
    }

    // public function index()
    // {
    //     //   $blogs = Blog::paginate(10);
    //     $blogs = Blog::with('user')->latest()->get()->map(function ($blog) {
    //         return $this->addImageUrl($blog);
    //     });

    //     return response()->json($blogs);
    // }

    public function show($id)
    {
        $blog = Blog::with('user')->findOrFail($id);
        return response()->json($this->addImageUrl($blog));
    }

    public function update(Request $request, $id)
{
    dd($request->all(), $id);
    $blog = Blog::findOrFail($id);

    if ($blog->register_id != Auth::id()) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $request->validate([
        'title'   => 'sometimes|required|string|max:255',
        'content' => 'sometimes|required|string',
        'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    if ($request->has('title')) {
        $blog->title = $request->title;
    }

    if ($request->has('content')) {
        $blog->content = $request->content;
    }

    if ($request->hasFile('image')) {
        if ($blog->image) {
            Storage::disk('public')->delete('blogs/' . $blog->image);
        }

        $imageName = time() . '_' . $request->image->getClientOriginalName();
        $request->image->storeAs('public/blogs', $imageName);
        $blog->image = $imageName;
    }

    $blog->save();
    $blog->refresh(); // ✅ ensures we return the latest DB values

    return response()->json([
        'message' => 'Blog updated successfully',
        'blog'    => $this->addImageUrl($blog)
    ]);
}


    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->register_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($blog->image) {
            Storage::disk('public')->delete('blogs/' . $blog->image);
        }

        $blog->delete();

        return response()->json(['message' => 'Blog deleted successfully']);
    }
}
