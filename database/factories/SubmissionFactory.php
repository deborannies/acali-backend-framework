<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'activity_id' => Activity::factory(),
            'student_id' => User::factory()->student(),
            'file_url' => 'submissions/' . fake()->uuid() . '.pdf',
            'original_name' => 'Relatorio_Parcial.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 245760,
            'notes' => 'Versão revisada conforme orientação.',
            'submitted_at' => now(),
        ];
    }
}
