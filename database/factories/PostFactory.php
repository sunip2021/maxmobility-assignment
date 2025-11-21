<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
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
           'article_name' =>$this->faker->paragraph(1),
            'description' =>$this->faker->paragraph(6),
            'status' =>$this ->faker->randomElement(['1','0']),
            'user_id' => User::all()->random()->id
        ];
    }
}
