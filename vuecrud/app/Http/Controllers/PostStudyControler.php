<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
        $this->middleware('verified')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        $posts = auth()->user()->posts()->latest()->get();
        
        return Inertia::render("Posts/Index", [
            "posts" => $posts->map(fn($post) => [
                'id' => $post->id,
                'title' => $post->title,
                'body' => $post->body,
                'can' => [
                    'update' => auth()->user()->can('update', $post),
                    'delete' => auth()->user()->can('delete', $post),
                ]
            ])
        ]);
    }

    public function create()
    {
        return Inertia::render("Posts/Create");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $request->user()->posts()->create($validated);
        return redirect()->route('posts.index');
    }

    public function show(Post $post)
    {
        return Inertia::render("Posts/View", [
            "post" => $post->only(['id', 'title', 'body', 'user_id']),
            "can" => [
                'update' => auth()->user()?->can('update', $post),
                'delete' => auth()->user()?->can('delete', $post),
            ]
        ]);
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return Inertia::render("Posts/Edit", [
            "post" => $post->only(['id', 'title', 'body']),
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $post->update($validated);
        return redirect()->route('posts.index');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index');
    }
}