<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; // Make sure this line exists

class PostController extends Controller
{
    public function home()
    {
        // Fetch latest 4 posts from DB
        $posts = Post::latest()->take(4)->get();

        // Pass $posts to the view
        return view('home', compact('posts'));
    }
}