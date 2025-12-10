<?php

namespace App\Http\Controllers;

use App\models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();

        $posts->each(function ($posts) {
            if ($posts->image) {
                $posts->image_url = url('storage/' . $posts->image);
            }
        });
        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required |string |max:255',
            'author' => 'required |string |max:255',
            'article' => 'required',
            'image' => 'nullable |image |mimes:jpg,jpeg,png]|max:2048',
        ]);

        $data = $request->only(['title', 'author', 'article']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = time() . '_' . $image->getClientOriginalName();
            $imagepath = $image->storeAs('posts', $imagename, 'public');
            $data['image'] = $imagepath;
        }
        $post = Post::create($data);

        if ($post->image) {
            $post->image_url = url('storage/' . $post->image);
        }

        return response()->json($post, 201);
    }

    public function show($id)
    {
        $post = Post::find($id);

        if ($post->image) {
            $post->image_url = url('storage/' . $post->image);
        }

        return response()->json($post);
    }

    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (! $post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $request->validate([
            'title' => 'string |max:255',
            'author' => 'string |max:255',
            'article' => 'nullable',
            'image' => 'nullable |image |mimes:jpg,jpeg,png]|max:2048',
        ]);

        $data = $request->only(['title', 'author', 'article']);

        if ($request->hasFile('image')) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }

            $image = $request->file('image');
            $imagename = time() . '_' . $image->getClientOriginalName();
            $imagepath = $image->storeAs('posts', $imagename, 'public');
            $data['image'] = $imagepath;
        }

        $post->update($data);

        if ($post->image) {
            $post->image_url = url('storage/' . $post->image);
        }

        return response()->json($post);
    }

    public function destroy($id)
    {
        $post = Post::find($id);

        if (! $post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();
        return response()->json(['message' => 'Post deleted successfully']);
    }
}
