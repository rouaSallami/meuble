<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $articles = Post::all();
        return view('back.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('back.articles.create'); // ✅ articles mish posts
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'author' => 'required',
            'image' => 'required|image',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'author' => $request->author,
            'image' => $imageName,
        ]);

        return redirect()->route('articles.index'); // ✅
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Post $article)
{
    return view('back.articles.edit', compact('article'));
}

public function update(Request $request, Post $article)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'author' => 'required',
        'image' => 'nullable|image',
    ]);

    $data = $request->only(['title', 'description', 'author']);

    if ($request->hasFile('image')) {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $data['image'] = $imageName;
    }

    $article->update($data);
    return redirect()->route('articles.index');
}

public function destroy(Post $article)
{
    $article->delete();
    return redirect()->route('articles.index');
}
}