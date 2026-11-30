<x-layouts.app :title="$project->title">

    <div class="mb-5">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">
            <span>← Voltar para Início</span>
        </a>
    </div>

    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                {{ $project->title }}
            </h1>
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500 mt-1">
                PROJETO DE PESQUISA
            </p>

            <div class="flex flex-wrap items-center gap-4 mt-4 text-xs text-slate-600 dark:text-slate-400">
                <x-status-badge :status="$project->status" />

                <span class="flex items-center gap-1.5">
                    <span class="text-slate-400">Responsável:</span>
                    <strong class="text-slate-800 dark:text-slate-200">{{ $project->professor->name }}</strong>
                </span>

                @if ($project->start_date)
                    <span class="flex items-center gap-1.5">
                        <span class="text-slate-400">Início:</span>
                        <strong class="text-slate-800 dark:text-slate-200">{{ $project->start_date->translatedFormat('M Y') }}</strong>
                    </span>
                @endif

                @if ($project->end_date)
                    <span class="flex items-center gap-1.5">
                        <span class="text-slate-400">Fim:</span>
                        <strong class="text-slate-800 dark:text-slate-200">{{ $project->end_date->translatedFormat('M Y') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        @can('update', $project)
            <div class="flex items-center gap-3">
                <a href="{{ route('projects.edit', $project) }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    <span>Editar Projeto</span>
                </a>
            </div>
        @endcan
    </div>

    <div class="border-b border-slate-200 dark:border-slate-800 mb-8 flex flex-wrap items-center gap-8 text-sm font-semibold">
        <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'overview']) }}"
           class="pb-3.5 border-b-2 flex items-center gap-2 transition {{ $activeTab === 'overview' ? 'border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400' }}">
            <span>Visão Geral</span>
        </a>

        <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'activities']) }}"
           class="pb-3.5 border-b-2 flex items-center gap-2 transition {{ $activeTab === 'activities' ? 'border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400' }}">
            <span>Atividades</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $project->activities->count() }}</span>
        </a>

        <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'team']) }}"
           class="pb-3.5 border-b-2 flex items-center gap-2 transition {{ $activeTab === 'team' ? 'border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400' }}">
            <span>Equipe</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $project->members->count() }}</span>
        </a>

        <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'documents']) }}"
           class="pb-3.5 border-b-2 flex items-center gap-2 transition {{ $activeTab === 'documents' ? 'border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400' }}">
            <span>Documentos</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $project->submissions->count() }}</span>
        </a>
    </div>

    @if ($activeTab === 'overview')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-7 shadow-xs">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-4">
                        RESUMO DO PROJETO
                    </h2>
                    <div class="text-slate-700 dark:text-slate-300 text-base leading-relaxed whitespace-pre-line">
                        {{ $project->description }}
                    </div>

                    <div class="mt-6 rounded-xl bg-blue-50/70 dark:bg-blue-950/40 border-l-4 border-blue-600 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">
                            STATUS DE RASTREABILIDADE ACALI
                        </p>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-1">
                            Este projeto possui {{ $project->activities->count() }} atividade(s) registrada(s), {{ $project->members->count() }} orientando(s) vinculado(s) e {{ $project->submissions->count() }} documento(s) submetido(s) no repositório centralizado.
                        </p>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-7 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                            ATIVIDADE RECENTE
                        </h2>
                        <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'activities']) }}"
                           class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline">
                            Ver tudo
                        </a>
                    </div>

                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($project->submissions->take(4) as $submission)
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xs font-bold">
                                        DOC
                                    </div>
                                    <div>
                                        <p class="text-sm text-slate-800 dark:text-slate-200">
                                            <strong>{{ $submission->student->name }}</strong> enviou o documento
                                            <a href="{{ route('submissions.download', $submission) }}" class="text-blue-600 dark:text-blue-400 font-semibold hover:underline">
                                                {{ $submission->original_name }}
                                            </a>
                                        </p>
                                        <p class="text-xs text-slate-400 mt-0.5">
                                            Tarefa: {{ $submission->activity->title }} • {{ $submission->submitted_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 dark:text-slate-400 py-4">
                                Nenhuma submissão registrada recentemente.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-4">
                        STATUS DO CRONOGRAMA
                    </h2>
                    <div class="flex items-center justify-between text-sm font-bold mb-2">
                        <span class="text-slate-700 dark:text-slate-200">Progresso Geral</span>
                        <span class="text-blue-600 dark:text-blue-400">{{ $indicators['completion_rate'] }}%</span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden mb-5">
                        <div class="h-full bg-blue-600 rounded-full" style="width: {{ $indicators['completion_rate'] }}%"></div>
                    </div>

                    <div class="space-y-3 text-xs">
                        @foreach ($project->activities->take(4) as $act)
                            <a href="{{ route('projects.activities.show', [$project, $act]) }}" class="flex items-start justify-between gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                                <div>
                                    <p class="font-bold text-slate-800 dark:text-slate-200">{{ $act->title }}</p>
                                    <p class="text-slate-400">Prazo: {{ $act->deadline->format('d/m/Y') }}</p>
                                </div>
                                <x-status-badge :status="$act->status" />
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                            EQUIPE ({{ $project->members->count() }})
                        </h2>
                        <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'team']) }}"
                           class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline">
                            Gerenciar
                        </a>
                    </div>

                    <div class="space-y-3">
                        @forelse ($project->members as $member)
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-slate-800 text-white text-xs font-bold flex items-center justify-center">
                                    {{ $member->initials() }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100 leading-tight">{{ $member->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $member->email }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Nenhum orientando vinculado até o momento.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($activeTab === 'activities')
        <div class="space-y-8">

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-800/60 border-b border-slate-200/80 dark:border-slate-800 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                <th class="py-4 px-6">Título</th>
                                <th class="py-4 px-4">Categoria</th>
                                <th class="py-4 px-4">Atribuída à</th>
                                <th class="py-4 px-4">Prazo</th>
                                <th class="py-4 px-4">Status</th>
                                <th class="py-4 px-6">Progresso</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                            @forelse ($project->activities as $activity)
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                                    <td class="py-4 px-6">
                                        <a href="{{ route('projects.activities.show', [$project, $activity]) }}"
                                           class="font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition block">
                                            {{ $activity->title }}
                                        </a>
                                        <span class="text-xs text-slate-400">
                                            {{ $activity->submissions->count() }} arquivo(s) enviado(s)
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                                            {{ $activity->category }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        @if ($activity->assignee)
                                            <div class="flex items-center gap-2.5">
                                                <span class="w-7 h-7 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold flex items-center justify-center">
                                                    {{ $activity->assignee->initials() }}
                                                </span>
                                                <span class="text-slate-700 dark:text-slate-300 font-medium">{{ $activity->assignee->name }}</span>
                                            </div>
                                        @else
                                            <span class="text-slate-400 text-xs">Não atribuído</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-slate-600 dark:text-slate-400 font-medium">
                                        {{ $activity->deadline->format('d M, Y') }}
                                    </td>
                                    <td class="py-4 px-4">
                                        <x-status-badge :status="$activity->status" />
                                    </td>
                                    <td class="py-4 px-6 w-44">
                                        <div class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">
                                            {{ $activity->progressPercentage() }}%
                                        </div>
                                        <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full {{ $activity->status === 'completed' ? 'bg-emerald-500' : ($activity->status === 'in_review' ? 'bg-amber-500' : 'bg-blue-600') }}"
                                                 style="width: {{ $activity->progressPercentage() }}%"></div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 px-6 text-center text-slate-500 dark:text-slate-400">
                                        Nenhuma tarefa cadastrada neste projeto até o momento.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h2 class="text-lg font-extrabold text-slate-900 dark:text-white mb-4">
                    Visão Geral de Desempenho
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <x-metric-card
                        title="TAXA DE CONCLUSÃO"
                        :value="$indicators['completion_rate'] . '%'"
                        subtitle="Proporção de tarefas entregues ou concluídas" />

                    <x-metric-card
                        title="TAREFAS ATIVAS"
                        :value="$indicators['active_tasks']"
                        subtitle="Demandas em aberto ou em andamento" />

                    <x-metric-card
                        title="CORREÇÕES / AVALIAÇÕES PENDENTES"
                        :value="$indicators['pending_reviews']"
                        subtitle="Aguardando avaliação ou revisão do orientador" />
                </div>
            </div>

            @can('create', [\App\Models\Activity::class, $project])
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-7 shadow-xs">
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white mb-1">
                        Nova Tarefa para a Equipe (RF_10)
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-5">
                        Delegue uma atividade definindo categoria, prazo e o estudante orientando responsável.
                    </p>

                    <form method="POST" action="{{ route('projects.activities.store', $project) }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="lg:col-span-2">
                                <label for="act_title" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                    Título da Tarefa *
                                </label>
                                <input type="text"
                                       id="act_title"
                                       name="title"
                                       value="{{ old('title') }}"
                                       required
                                       placeholder="Ex: Refinamento do Design System"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                                @error('title')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="act_category" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                    Categoria *
                                </label>
                                <select id="act_category"
                                        name="category"
                                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                                    @foreach (['Modelagem', 'Fundamentação', 'Documentação', 'Desenvolvimento'] as $cat)
                                        <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="act_deadline" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                    Prazo de Entrega *
                                </label>
                                <input type="date"
                                       id="act_deadline"
                                       name="deadline"
                                       value="{{ old('deadline', now()->addDays(14)->toDateString()) }}"
                                       required
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                                @error('deadline')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="assigned_to" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                    Estudante Responsável *
                                </label>
                                <select id="assigned_to"
                                        name="assigned_to"
                                        required
                                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                                    <option value="">Selecione um orientando da equipe...</option>
                                    @foreach ($project->members as $member)
                                        <option value="{{ $member->id }}" @selected((int) old('assigned_to') === $member->id)>
                                            {{ $member->name }} ({{ $member->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('assigned_to')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="act_description" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                    Diretrizes e Critérios de Entrega
                                </label>
                                <input type="text"
                                       id="act_description"
                                       name="description"
                                       value="{{ old('description') }}"
                                       placeholder="Descreva o formato esperado da entrega (ex: PDF com fichamento ou protótipo)..."
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                                @error('description')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                                + Criar e Atribuir Tarefa
                            </button>
                        </div>
                    </form>
                </div>
            @endcan
        </div>
    @endif

    @if ($activeTab === 'team')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-7 shadow-xs">
                <h2 class="text-lg font-extrabold text-slate-900 dark:text-white mb-1">
                    Membros da Equipe de Pesquisa
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">
                    Estudantes vinculados através do relacionamento N:N (`project_user`).
                </p>

                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($project->members as $member)
                        <div class="py-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-slate-800 text-white text-xs font-bold flex items-center justify-center">
                                    {{ $member->initials() }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $member->name }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $member->email }}</p>
                                </div>
                            </div>

                            @can('manageMembers', $project)
                                <form method="POST" action="{{ route('projects.members.destroy', [$project, $member]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs font-semibold text-red-600 dark:text-red-400 hover:underline cursor-pointer">
                                        Revogar Acesso
                                    </button>
                                </form>
                            @endcan
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 dark:text-slate-400 py-6">
                            Nenhum estudante orientando vinculado a este projeto ainda.
                        </p>
                    @endforelse
                </div>
            </div>

            @can('manageMembers', $project)
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-7 shadow-xs h-fit">
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white mb-1">
                        Convidar Novo Membro (RF_07)
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-5">
                        Vincule um estudante orientando pelo seu e-mail institucional cadastrado.
                    </p>

                    <form method="POST" action="{{ route('projects.members.store', $project) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="member_email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                E-mail do Estudante *
                            </label>
                            <input type="email"
                                   id="member_email"
                                   name="email"
                                   list="available_students_list"
                                   value="{{ old('email') }}"
                                   required
                                   placeholder="estudante@acali.edu.br"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                            <datalist id="available_students_list">
                                @foreach ($availableStudents as $stu)
                                    <option value="{{ $stu->email }}">{{ $stu->name }}</option>
                                @endforeach
                            </datalist>
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 px-4 shadow-sm transition cursor-pointer">
                            Vincular à Equipe
                        </button>
                    </form>
                </div>
            @endcan
        </div>
    @endif

    @if ($activeTab === 'documents')
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-7 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        Repositório Centralizado de Documentos (RF_13)
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Catálogo unificado de todas as entregas submetidas pelos estudantes nas atividades do projeto.
                    </p>
                </div>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($project->submissions as $doc)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-xs shrink-0">
                                FILE
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">
                                    {{ $doc->original_name }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    Atividade:
                                    <a href="{{ route('projects.activities.show', [$project, $doc->activity]) }}" class="font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                                        {{ $doc->activity->title }}
                                    </a>
                                    • Enviado por <strong>{{ $doc->student->name }}</strong>
                                    em {{ $doc->submitted_at->format('d/m/Y H:i') }} ({{ $doc->formattedSize() }})
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('submissions.download', $doc) }}"
                               class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-blue-600 hover:text-white text-slate-700 dark:text-slate-200 text-xs font-bold transition">
                                Baixar Arquivo
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400 py-8 text-center">
                        Nenhum documento foi submetido neste projeto até o momento.
                    </p>
                @endforelse
            </div>
        </div>
    @endif
</x-layouts.app>
