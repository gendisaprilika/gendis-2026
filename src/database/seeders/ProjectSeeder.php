<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
{
    Project::insert([
        [
            'title' => 'Aplikasi Manajemen Kontak',
            'description' => 'Sistem pengelolaan data sederhana.',
            'image' => null,
            'tech_stack' => json_encode(['Python']),
            'link' => '#',
        ],
        [
            'title' => 'Remake Spotify UI',
            'description' => 'Latihan layouting Flexbox & Grid.',
            'image' => null,
            'tech_stack' => json_encode(['HTML', 'CSS']),
            'link' => '#',
        ],
    ]);
}
