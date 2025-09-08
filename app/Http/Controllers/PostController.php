<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {
        $posts = Post::all();

        return view('posts.index', compact('posts'));
    }

    public function new() {
        return view('posts.new');
    }

    public function add(Request $request) {

        Post::create($request->all());

        return redirect('/posts/index');
    }

    public function destroy($id) {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect('/posts/index');
    }

    public function create() {

    }

    public function show () {

    }

    
}
