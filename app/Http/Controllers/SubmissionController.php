<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubmissionRequest;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Submission;
use App\Services\SubmissionStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionController extends Controller
{
    public function __construct(
        private readonly SubmissionStorageService $storageService
    ) {}

    public function store(StoreSubmissionRequest $request, Project $project, Activity $activity): RedirectResponse
    {
        if ($activity->project_id !== $project->id) {
            abort(404);
        }

        $this->storageService->storeSubmission(
            activity: $activity,
            student: $request->user(),
            file: $request->file('file'),
            notes: $request->validated('notes')
        );

        return redirect()
            ->route('projects.activities.show', [$project, $activity])
            ->with('success', 'Entrega submetida com sucesso! O status da atividade foi atualizado para "Entregue".');
    }

    public function download(Request $request, Submission $submission): StreamedResponse
    {
        $project = $submission->activity->project;

        if ($request->user()->cannot('view', $project)) {
            abort(403, 'Você não tem permissão para baixar arquivos deste projeto.');
        }

        if (! Storage::disk('public')->exists($submission->file_url)) {
            abort(404, 'Arquivo físico não encontrado no armazenamento.');
        }

        return Storage::disk('public')->download($submission->file_url, $submission->original_name);
    }

    public function destroy(Request $request, Submission $submission): RedirectResponse
    {
        $activity = $submission->activity;
        $project = $activity->project;

        $isOwnerStudent = $submission->student_id === $request->user()->id;
        $isProjectProfessor = $project->professor_id === $request->user()->id;

        if (! $isOwnerStudent && ! $isProjectProfessor) {
            abort(403, 'Você não tem permissão para remover esta submissão.');
        }

        $submission->delete();

        return redirect()
            ->route('projects.activities.show', [$project, $activity])
            ->with('success', 'Submissão e arquivo físico removidos com sucesso.');
    }
}
