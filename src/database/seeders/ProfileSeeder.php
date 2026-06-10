<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
{
    Profile::create([
        'name' => 'Gendis',
        'role' => 'Computer Science Student',
        'bio' => 'Mahasiswa Ilmu Komputer yang sedang belajar membangun solusi digital melalui kode yang bersih dan desain yang bermakna.',
    ]);
}
