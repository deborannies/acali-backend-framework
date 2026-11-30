<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Project;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AcaliCoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_authenticate_with_valid_credentials_and_logout(): void
    {
        $professor = User::factory()->professor()->create([
            'email' => 'elena@acali.edu.br',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login.authenticate'), [
            'email' => 'elena@acali.edu.br',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('projects.index'));
        $this->assertAuthenticatedAs($professor);

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_credentials_and_returns_error_message(): void
    {
        User::factory()->professor()->create([
            'email' => 'elena@acali.edu.br',
            'password' => 'password123',
        ]);

        $response = $this->from(route('login'))->post(route('login.authenticate'), [
            'email' => 'elena@acali.edu.br',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_professor_can_create_project_and_closure_validation_rejects_single_word_title(): void
    {
        $professor = User::factory()->professor()->create();

        $invalidResponse = $this->actingAs($professor)
            ->from(route('projects.create'))
            ->post(route('projects.store'), [
                'title' => 'Gamificacao',
                'description' => 'Descrição detalhada com mais de quinze caracteres para teste.',
            ]);

        $invalidResponse->assertRedirect(route('projects.create'));
        $invalidResponse->assertSessionHasErrors(['title']);

        $validResponse = $this->actingAs($professor)->post(route('projects.store'), [
            'title' => 'Gamificação em Sistemas E-learning',
            'description' => 'Investigando o impacto de elementos de gamificação na motivação de estudantes.',
            'start_date' => '2026-03-01',
            'end_date' => '2027-03-01',
        ]);

        $project = Project::where('title', 'Gamificação em Sistemas E-learning')->first();
        $this->assertNotNull($project);
        $this->assertEquals('active', $project->status);
        $validResponse->assertRedirect(route('projects.show', $project));
    }

    public function test_student_cannot_create_or_update_projects(): void
    {
        $professor = User::factory()->professor()->create();
        $student = User::factory()->student()->create();
        $project = Project::factory()->create(['professor_id' => $professor->id]);

        $this->actingAs($student)
            ->get(route('projects.create'))
            ->assertForbidden();

        $this->actingAs($student)
            ->post(route('projects.store'), [
                'title' => 'Projeto Não Autorizado',
                'description' => 'Tentativa de criação por perfil de estudante.',
            ])
            ->assertForbidden();

        $this->actingAs($student)
            ->put(route('projects.update', $project), [
                'title' => 'Tentativa de Edição',
                'description' => 'Tentativa de edição por perfil de estudante.',
                'status' => 'finished',
            ])
            ->assertForbidden();
    }

    public function test_professor_can_invite_student_to_team_and_assign_activity(): void
    {
        $professor = User::factory()->professor()->create();
        $student = User::factory()->student()->create(['email' => 'marcos@acali.edu.br']);
        $project = Project::factory()->create(['professor_id' => $professor->id]);

        $inviteResponse = $this->actingAs($professor)->post(route('projects.members.store', $project), [
            'email' => 'marcos@acali.edu.br',
        ]);

        $inviteResponse->assertRedirect(route('projects.show', ['project' => $project, 'tab' => 'team']));
        $this->assertTrue($project->members()->where('users.id', $student->id)->exists());

        $activityResponse = $this->actingAs($professor)->post(route('projects.activities.store', $project), [
            'title' => 'Refinamento do Design System',
            'category' => 'Modelagem',
            'description' => 'Criar componentes padronizados.',
            'deadline' => now()->addDays(10)->toDateString(),
            'assigned_to' => $student->id,
        ]);

        $activityResponse->assertRedirect(route('projects.show', ['project' => $project, 'tab' => 'activities']));
        $this->assertDatabaseHas('activities', [
            'project_id' => $project->id,
            'assigned_to' => $student->id,
            'title' => 'Refinamento do Design System',
            'status' => 'todo',
        ]);
    }

    public function test_non_member_student_gets_403_when_viewing_private_project(): void
    {
        $professor = User::factory()->professor()->create();
        $outsiderStudent = User::factory()->student()->create();
        $project = Project::factory()->create(['professor_id' => $professor->id]);

        $this->actingAs($outsiderStudent)
            ->get(route('projects.show', $project))
            ->assertForbidden();
    }

    public function test_student_can_upload_submission_with_hashname_and_observer_deletes_physical_file(): void
    {
        Storage::fake('public');

        $professor = User::factory()->professor()->create();
        $student = User::factory()->student()->create();
        $project = Project::factory()->create(['professor_id' => $professor->id]);
        $project->members()->attach($student->id, ['joined_at' => now()]);

        $activity = Activity::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $student->id,
            'status' => 'todo',
        ]);

        $uploadedFile = UploadedFile::fake()->create('Artigo_Cientifico_V1.pdf', 512, 'application/pdf');
        $expectedHashName = $uploadedFile->hashName();

        $response = $this->actingAs($student)->post(
            route('projects.activities.submissions.store', [$project, $activity]),
            [
                'file' => $uploadedFile,
                'notes' => 'Primeira versão completa do artigo.',
            ]
        );

        $response->assertRedirect(route('projects.activities.show', [$project, $activity]));

        $this->assertEquals('delivered', $activity->fresh()->status);

        $submission = Submission::where('activity_id', $activity->id)->first();
        $this->assertNotNull($submission);
        $this->assertStringEndsWith($expectedHashName, $submission->file_url);
        Storage::disk('public')->assertExists($submission->file_url);

        $filePath = $submission->file_url;
        $this->actingAs($student)
            ->delete(route('submissions.destroy', $submission))
            ->assertRedirect(route('projects.activities.show', [$project, $activity]));

        $this->assertDatabaseMissing('submissions', ['id' => $submission->id]);
        Storage::disk('public')->assertMissing($filePath);
    }
}
