<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
public function run(): void
{
    Post::insert([
        [
            'title' => 'Memahami Perulangan di Python',
            'excerpt' => 'Belajar dasar looping di Python.',
            'published_at' => now(),
        ],
        [
            'title' => 'Belajar Flexbox',
            'excerpt' => 'Dasar layout modern CSS.',
            'published_at' => now(),
        ],
    ]);
}
