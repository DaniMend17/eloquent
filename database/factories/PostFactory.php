<?php

namespace Database\Factories;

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
            'title' => fake()->title(),
            'body' => fake()->text(),
            //*Hacemos esto para representar que un Post pertenece a una Categoria y una categoria pertenece a muchos posts.
            'categoria_id' => fake()->numberBetween(1, 10),
        ];
    }
}
