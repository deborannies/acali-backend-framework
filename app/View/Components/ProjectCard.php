<?php

namespace App\View\Components;

use App\Models\Project;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProjectCard extends Component
{
    public int $progress;

    public function __construct(
        public Project $project
    ) {
        $this->progress = $project->progressPercentage();
    }

    public function render(): View|Closure|string
    {
        return view('components.project-card');
    }
}
