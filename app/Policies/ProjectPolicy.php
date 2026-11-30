<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Project $project): bool
    {
        return $project->hasParticipant($user);
    }

    public function create(User $user): bool
    {
        return $user->isProfessor();
    }

    public function update(User $user, Project $project): bool
    {
        return $user->isProfessor() && $project->professor_id === $user->id;
    }

    public function manageMembers(User $user, Project $project): bool
    {
        return $user->isProfessor() && $project->professor_id === $user->id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->isProfessor() && $project->professor_id === $user->id;
    }
}
