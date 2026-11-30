<?php

namespace App\Http\Controllers;

use App\Http\Requests\InviteMemberRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectMemberController extends Controller
{

    public function store(InviteMemberRequest $request, Project $project): RedirectResponse
    {
        $student = User::where('email', $request->validated('email'))->firstOrFail();

        $project->members()->attach($student->id, [
            'joined_at' => now(),
        ]);

        return redirect()
            ->route('projects.show', ['project' => $project, 'tab' => 'team'])
            ->with('success', "Convite efetivado! {$student->name} agora integra a equipe do projeto.");
    }

    public function destroy(Request $request, Project $project, User $user): RedirectResponse
    {
        if ($request->user()->cannot('manageMembers', $project)) {
            abort(403, 'Apenas o professor orientador pode gerenciar a equipe.');
        }

        $project->members()->detach($user->id);

        return redirect()
            ->route('projects.show', ['project' => $project, 'tab' => 'team'])
            ->with('success', "Acesso de {$user->name} revogado do projeto (histórico de entregas preservado).");
    }
}
