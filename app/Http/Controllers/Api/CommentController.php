<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Blog;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    
    public function index($blogId)
    {
        $blog = Blog::findOrFail($blogId);
        $comments = $blog->comments()->latest()->get();

        return response()->json([
            'success' => true,
            'data'    => $comments
        ], 200);
    }

    
    public function store(Request $request, $blogId)
    {
        $request->validate([
            'email'   => 'required|email|max:100',
            'comment' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'blog_id' => $blogId,
            'email'   => $request->email,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully!',
            'data'    => $comment
        ], 201);
    }

    // Delete a comment
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted successfully!'
        ], 200);
    }
}
