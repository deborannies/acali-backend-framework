<a href="{{ route('projects.show', $project) }}"
   class="group block bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-xs hover:shadow-md hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-200 flex flex-col justify-between">
    <div>
        <div class="flex items-center justify-between gap-4 mb-5">
            <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-950/70 text-blue-600 dark:text-blue-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>

            <x-status-badge :status="$project->status" />
        </div>

        <h3 class="text-lg font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors line-clamp-2">
            {{ $project->title }}
        </h3>

        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 line-clamp-3 leading-relaxed">
            {{ $project->description }}
        </p>
    </div>

    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80">
        <div class="flex items-center justify-between text-xs font-semibold mb-2">
            <span class="text-slate-500 dark:text-slate-400">Progresso Geral</span>
            <span class="{{ $project->status === 'finished' ? 'text-emerald-600 dark:text-emerald-400' : 'text-blue-600 dark:text-blue-400' }}">
                {{ $progress }}%
            </span>
        </div>
        <div class="w-full h-2 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all duration-500 {{ $project->status === 'finished' ? 'bg-slate-600 dark:bg-emerald-500' : 'bg-blue-600' }}"
                 style="width: {{ $progress }}%"></div>
        </div>
    </div>
</a>
