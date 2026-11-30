<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MetricCard extends Component
{
    public function __construct(
        public string $title,
        public string|int $value,
        public string $subtitle,
        public string $accent = 'text-blue-600 dark:text-blue-400'
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.metric-card');
    }
}
