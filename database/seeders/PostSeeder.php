<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::create([
            'title' => 'Post',
            'content' => 'This is the content of the first post.'
        ]);
        Post::create([
            'title' => 'Post',
            'content' => 'This is the content of the second post.'
        ]);
        Post::create([
            'title' => 'Post',
            'content' => 'This is the content of the third post.'
        ]);
        Post::create([
            'title' => 'Post',
            'content' => 'This is the content of the fourth post.'
        ]);
    }
}