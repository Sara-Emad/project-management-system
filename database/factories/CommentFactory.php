<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $commentableType = fake()->randomElement([Project::class, Task::class]);
        $commentableId = $commentableType === Project::class
            ? Project::factory()
            : Task::factory();

        return [
            'body' => fake()->paragraph(2),
            'commentable_type' => $commentableType,
            'commentable_id' => $commentableId,
            'user_id' => User::factory(),
        ];
    }
}

