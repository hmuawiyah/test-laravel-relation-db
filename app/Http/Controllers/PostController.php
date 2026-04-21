<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
{
    $posts = Post::with('user','comments')->get();
    return view('posts.index', compact('posts'));
}

public function store(Request $request)
{
    Post::create([
        'user_id' => auth()->id(),
        'title' => $request->title,
        'content' => $request->content,
    ]);

    return back();
}
}
