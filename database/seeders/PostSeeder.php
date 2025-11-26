<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts=Post::factory(50)->create();

        foreach($posts as $post){
            $tags=rand(1,5);
            $tagsIds=Tag::all()->random($tags)->pluck('id');
            $post->tags()->attach($tagsIds);
            $post->comments()->create([
            'text' => 'This is a comment.',
            'user_id' => User::all()->random()->id,
            ]);
        }

    }
}