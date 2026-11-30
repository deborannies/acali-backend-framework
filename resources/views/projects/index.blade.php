<x-layouts.app title="Meus Projetos">

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
            Meus Projetos
        </h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1.5 text-base">
            Gerencie o progresso das suas pesquisas atuais ou inicie uma nova linha de trabalho.
        </p>
    </div>

    <div class="border-b border-slate-200 dark:border-slate-800 mb-8 flex items-center gap-8 text-sm font-semibold">
        <a href="{{ route('projects.index') }}"
           class="pb-3.5 border-b-2 flex items-center gap-2 transition {{ $currentStatus === null ? 'border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            <span>Todos os Projetos</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $summary['total'] }}</span>
        </a>

        <a href="{{ route('projects.index', ['status' => 'active']) }}"
           class="pb-3.5 border-b-2 flex items-center gap-2 transition {{ $currentStatus === 'active' ? 'border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Ativos</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $summary['active'] }}</span>
        </a>

        <a href="{{ route('projects.index', ['status' => 'finished']) }}"
           class="pb-3.5 border-b-2 flex items-center gap-2 transition {{ $currentStatus === 'finished' ? 'border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Finalizados</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $summary['finished'] }}</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($projects as $project)
            <x-project-card :project="$project" />
        @empty
            <div class="col-span-full bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-10 text-center">
                <p class="text-base font-semibold text-slate-700 dark:text-slate-300">
                    Nenhum projeto de pesquisa encontrado para este filtro.
                </p>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                    @if (auth()->user()->isProfessor())
                        Inicie uma nova linha de pesquisa clicando no botão de criação.
                    @else
                        Aguarde o convite do seu professor orientador para visualizar projetos.
                    @endif
                </p>
            </div>
        @endforelse

        @can('create', \App\Models\Project::class)
            <a href="{{ route('projects.create') }}"
               class="group rounded-2xl border-2 border-dashed border-slate-300 dark:border-slate-700 hover:border-blue-500 dark:hover:border-blue-500 bg-slate-50/60 dark:bg-slate-900/40 p-8 flex flex-col items-center justify-center text-center min-h-[230px] transition-all">
                <div class="w-12 h-12 rounded-full bg-slate-200/80 dark:bg-slate-800 text-slate-600 dark:text-slate-300 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center text-2xl font-light transition-colors mb-4">
                    +
                </div>
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400">
                    Criar Novo Projeto
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Inicie uma nova linha de pesquisa
                </p>
            </a>
        @endcan
    </div>
</x-layouts.app>
