<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentsController extends Controller
{
    // Create comment (harus login)
    public function store(Request $request, $postId)
    {
        $this->validate($request, [
            'content' => 'required|string',
        ]);

        $post = Post::find($postId);
        if (!$post) {
            abort(404);
        }

        $comment = Comment::create([
            'user_id' => Auth::user()->id,
            'post_id' => $post->id,
            'content' => $request->input('content'),
        ]);

        return response()->json($comment->load(['user' => function ($q) {
            $q->select('id', 'name');
        }]), 201);
    }

    // Get komentar berdasarkan post (public)
    public function index($postId)
    {
        $post = Post::find($postId);
        if (!$post) {
            abort(404);
        }

        $comments = Comment::with(['user' => function ($q) {
                $q->select('id', 'name');
            }])
            ->where('post_id', $postId)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($comments, 200);
    }
}