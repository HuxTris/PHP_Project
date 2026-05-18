<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // fake() là một thư viện siêu việt giúp tạo ra dữ liệu giả y như thật
            'title' => fake()->sentence(6), // Tạo một câu văn ngẫu nhiên gồm 6 chữ làm tiêu đề
            'content' => fake()->paragraph(3), // Tạo một đoạn văn ngẫu nhiên gồm 3 câu
            'views' => fake()->numberBetween(10, 1000), // Bốc ngẫu nhiên số lượt xem từ 10 đến 1000
        ];
    }
}
