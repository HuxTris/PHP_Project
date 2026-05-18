<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gọi thẳng Model Post, yêu cầu Factory "sản xuất hàng loạt" 10 bài viết và lưu vào Database
        Post::factory(10)->create();
    }
}
