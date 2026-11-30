<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectMetricsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectMetricsService $metricsService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->query('status');

        $query = $user->isProfessor()
            ? $user->ownedProjects()->with(['activities', 'members', 'professor'])
            : $user->memberProjects()->with(['activities', 'members', 'professor']);

        if (in_array($statusFilter, ['active', 'finished'], true)) {
            $query->where('status', $statusFilter);
        }

        $projects = $query->latest()->get();
        $summary = $this->metricsService->getPortfolioSummary($user);

        return view('projects.index', [
            'projects' => $projects,
            'summary' => $summary,
            'currentStatus' => $statusFilter,
        ]);
    }

    public function create(Request $request): View
    {
        if ($request->user()->cannot('create', Project::class)) {
            abort(403, 'Apenas professores pesquisadores podem criar projetos.');
        }

        return view('projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $project = Project::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'active',
            'professor_id' => $request->user()->id,
            'start_date' => $validated['start_date'] ?? now()->toDateString(),
            'end_date' => $validated['end_date'] ?? null,
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Projeto de pesquisa criado com sucesso e definido como Ativo!');
    }

    public function show(Request $request, Project $project): View
    {
        if ($request->user()->cannot('view', $project)) {
            abort(403, 'Você não faz parte da equipe deste projeto de pesquisa.');
        }

        $project->load([
            'professor',
            'members',
            'activities.assignee',
            'activities.submissions.student',
            'submissions.student',
            'submissions.activity',
        ]);

        $indicators = $this->metricsService->getProjectIndicators($project);
        $availableStudents = User::where('role', 'student')
            ->whereNotIn('id', $project->members->pluck('id'))
            ->orderBy('name')
            ->get();

        $activeTab = $request->query('tab', 'overview');

        return view('projects.show', [
            'project' => $project,
            'indicators' => $indicators,
            'availableStudents' => $availableStudents,
            'activeTab' => $activeTab,
        ]);
    }

    public function edit(Request $request, Project $project): View
    {
        if ($request->user()->cannot('update', $project)) {
            abort(403, 'Apenas o professor coordenador pode editar este projeto.');
        }

        return view('projects.edit', [
            'project' => $project,
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Configurações do projeto atualizadas com sucesso!');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        if ($request->user()->cannot('delete', $project)) {
            abort(403, 'Apenas o professor coordenador pode excluir este projeto.');
        }

        foreach ($project->submissions as $submission) {
            $submission->delete();
        }

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Projeto de pesquisa removido com sucesso.');
    }
}
