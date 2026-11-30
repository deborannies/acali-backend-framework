<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusBadge extends Component
{
    public string $label;
    public string $classes;
    public string $dotClass;

    public function __construct(
        public string $status
    ) {
        [$this->label, $this->classes, $this->dotClass] = match ($status) {
            'active' => ['ATIVO', 'bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300', 'bg-blue-600'],
            'finished' => ['FINALIZADO', 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300', 'bg-emerald-600'],
            'in_progress' => ['Em andamento', 'bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300', 'bg-blue-600'],
            'delivered' => ['Entregue', 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300', 'bg-indigo-600'],
            'in_review' => ['Em revisão', 'bg-amber-50 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300', 'bg-amber-500'],
            'completed' => ['Concluído', 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300', 'bg-emerald-600'],
            default => ['A fazer', 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300', 'bg-slate-500'],
        };
    }

    public function render(): View|Closure|string
    {
        return view('components.status-badge');
    }
}
