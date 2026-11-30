<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\Project;
use App\Models\User;

class ActivityPolicy
{

    public function view(User $user, Activity $activity): bool
    {
        return $activity->project->hasParticipant($user);
    }

    public function create(User $user, Project $project): bool
    {
        return $user->isProfessor() && $project->professor_id === $user->id && $project->status === 'active';
    }

    public function update(User $user, Activity $activity): bool
    {
        return $user->isProfessor() && $activity->project->professor_id === $user->id;
    }

    public function submit(User $user, Activity $activity): bool
    {
        if ($activity->project->status !== 'active') {
            return false;
        }

        if ($user->isProfessor() && $activity->project->professor_id === $user->id) {
            return true;
        }

        if (! $activity->project->hasParticipant($user)) {
            return false;
        }

        return $activity->assigned_to === null || $activity->assigned_to === $user->id;
    }
}
