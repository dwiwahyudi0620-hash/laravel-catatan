<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Note>
 */
class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => null,
            'title' => fake()->sentence(4),
            'content' => fake()->paragraph(),
            'color' => null,
            'is_pinned' => false,
            'is_archived' => false,
            'is_starred' => false,
            'remind_at' => null,
            'external_id' => null,
            'share_token' => null,
        ];
    }

    public function categorized(): static
    {
        return $this->state(fn (array $attributes) => [
            'category_id' => Category::factory()->create(['user_id' => $attributes['user_id']])->id,
        ]);
    }
}
