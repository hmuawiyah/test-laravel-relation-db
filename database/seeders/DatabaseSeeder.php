<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // buat 5 user
        User::factory(5)->create()->each(function ($user) {

            // tiap user punya 3 post
            $posts = Post::factory(3)->create([
                'user_id' => $user->id
            ]);

            // tiap post punya 2 comment
            foreach ($posts as $post) {
                Comment::factory(2)->create([
                    'post_id' => $post->id
                ]);
            }
        });
    }
}