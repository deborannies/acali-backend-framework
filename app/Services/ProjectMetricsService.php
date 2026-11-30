<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;

class ProjectMetricsService
{

    public function getProjectIndicators(Project $project): array
    {
        $activities = $project->activities()->get();
        $total = $activities->count();

        $completedCount = $activities->whereIn('status', ['completed', 'delivered'])->count();
        $completionRate = $total > 0 ? (int) round(($completedCount / $total) * 100) : ($project->status === 'finished' ? 100 : 0);

        $activeTasks = $activities->whereIn('status', ['todo', 'in_progress'])->count();
        $pendingReviews = $activities->whereIn('status', ['delivered', 'in_review'])->count();
        $overdueTasks = $activities->filter(fn ($a) => $a->isOverdue())->count();
        $totalSubmissions = $project->submissions()->count();

        return [
            'completion_rate' => $completionRate,
            'active_tasks' => $activeTasks,
            'pending_reviews' => $pendingReviews,
            'overdue_tasks' => $overdueTasks,
            'total_submissions' => $totalSubmissions,
        ];
    }

    public function getPortfolioSummary(User $user): array
    {
        $query = $user->isProfessor()
            ? $user->ownedProjects()
            : $user->memberProjects();

        $all = $query->get();

        return [
            'total' => $all->count(),
            'active' => $all->where('status', 'active')->count(),
            'finished' => $all->where('status', 'finished')->count(),
        ];
    }
}
