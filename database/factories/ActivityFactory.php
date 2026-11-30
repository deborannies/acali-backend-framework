<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'assigned_to' => User::factory()->student(),
            'title' => 'Atividade: ' . fake()->words(4, true),
            'category' => fake()->randomElement(['Modelagem', 'Fundamentação', 'Documentação', 'Desenvolvimento']),
            'description' => fake()->paragraph(),
            'deadline' => now()->addDays(15),
            'status' => 'todo',
            'feedback' => null,
        ];
    }
}
