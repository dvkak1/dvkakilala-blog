<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;

class PostController extends Controller
{
    public function add_post(Request $request) {
        $post = new Post();
        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();

    }

    public function view_post(Request $request) {
        $post = Post::all();
        return view()
    }

    public function update_post(Request $request, $id): void{
        $post = Post::find($id);
        $post->title = $request->title();
        $post->content = $request->content();
        $post->save();
    }

     public function delete_post(Request $request, $id): void{
        $post = Post::find($id);
        $post->delete();

    }

}
