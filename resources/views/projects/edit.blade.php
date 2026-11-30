<x-layouts.app title="Editar Projeto">
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline mb-6">
            <span>← Voltar para Detalhes do Projeto</span>
        </a>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">
                        Editar Configurações do Projeto
                    </h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Atualize o escopo, cronograma ou status de vigência da pesquisa.
                    </p>
                </div>
                <x-status-badge :status="$project->status" />
            </div>

            <form method="POST" action="{{ route('projects.update', $project) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">
                        Título do Projeto *
                    </label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title', $project->title) }}"
                           required
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
                    @error('title')
                        <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">
                        Resumo do Projeto *
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="5"
                              required
                              class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">
                            Status da Pesquisa
                        </label>
                        <select id="status"
                                name="status"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                            <option value="active" @selected(old('status', $project->status) === 'active')>Pesquisa Ativa</option>
                            <option value="finished" @selected(old('status', $project->status) === 'finished')>Finalizado</option>
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="start_date" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">
                            Data de Início
                        </label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                        @error('start_date')
                            <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_date" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">
                            Previsão de Término
                        </label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                        @error('end_date')
                            <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <a href="{{ route('projects.show', $project) }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                        Salvar Alterações
                    </button>
                </div>
            </form>

            @can('delete', $project)
                <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-red-600 dark:text-red-400">Zona de Exclusão</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Remove o projeto e todas as tarefas e arquivos vinculados.</p>
                    </div>
                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Confirma a exclusão definitiva deste projeto?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 dark:bg-red-950/60 text-red-600 dark:text-red-400 hover:bg-red-100 text-xs font-bold transition cursor-pointer">
                            Excluir Projeto
                        </button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
</x-layouts.app>
