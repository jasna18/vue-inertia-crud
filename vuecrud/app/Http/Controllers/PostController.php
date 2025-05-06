<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //create a Posts folder  in resources/js/Pages/Posts
    // and Index.vue file is created in Posts folder
    public function index()
    {
        $posts = Post::get();
        return Inertia::render("Posts/Index", [
              "posts" => $posts
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    //HERE CREATE A FORM FOR CREATING A POST
    //create a Create.vue file in Posts folder
    //and create a form in Create.vue file
    //and create a route for creating a post in web.php file
    public function create()
    {
        return Inertia::render("Posts/Create");

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        Post::create($request->all());

        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::findOrFail($id);
        return Inertia::render("Posts/View",[
            "post" => $post,
        ]
         );

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::findOrFail($id);
// dd($post);
        return Inertia::render("Posts/Edit", [
            "post" => $post,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);
        $post = Post::findOrFail($id);
        $post->update($request->all());
        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('posts.index');
    }
}
