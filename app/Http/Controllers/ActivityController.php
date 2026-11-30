<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Models\Activity;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ActivityController extends Controller
{

    public function store(StoreActivityRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();

        $activity = $project->activities()->create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'deadline' => $validated['deadline'],
            'assigned_to' => $validated['assigned_to'],
            'status' => 'todo',
        ]);

        return redirect()
            ->route('projects.show', ['project' => $project, 'tab' => 'activities'])
            ->with('success', "Tarefa \"{$activity->title}\" criada com status 'A fazer' e atribuída com sucesso!");
    }

    public function show(Request $request, Project $project, Activity $activity): View
    {
        if ($activity->project_id !== $project->id) {
            abort(404);
        }

        if ($request->user()->cannot('view', $activity)) {
            abort(403, 'Você não tem permissão para acessar esta atividade.');
        }

        $activity->load(['project.professor', 'assignee', 'submissions.student']);

        return view('activities.show', [
            'project' => $project,
            'activity' => $activity,
        ]);
    }

    public function updateStatus(Request $request, Project $project, Activity $activity): RedirectResponse
    {
        if ($activity->project_id !== $project->id) {
            abort(404);
        }

        if ($request->user()->cannot('update', $activity)) {
            abort(403, 'Apenas o professor coordenador pode avaliar entregas ou alterar o status.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['todo', 'in_progress', 'delivered', 'in_review', 'completed'])],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Selecione um status para a avaliação.',
            'status.in' => 'O status informado é inválido.',
        ]);

        $activity->update([
            'status' => $validated['status'],
            'feedback' => $validated['feedback'] ?? $activity->feedback,
        ]);

        return redirect()
            ->route('projects.activities.show', [$project, $activity])
            ->with('success', 'Avaliação e status da tarefa atualizados com sucesso!');
    }
}
