<x-layouts.app :title="$activity->title">
    <div class="mb-5">
        <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'activities']) }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">
            <span>← Voltar para Atividades do Projeto</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-7 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                        {{ $activity->category }}
                    </span>
                    <x-status-badge :status="$activity->status" />
                </div>

                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">
                    {{ $activity->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-6 mt-3 text-xs text-slate-500 dark:text-slate-400">
                    <span>
                        Projeto: <strong class="text-slate-800 dark:text-slate-200">{{ $project->title }}</strong>
                    </span>
                    <span>
                        Responsável:
                        <strong class="text-slate-800 dark:text-slate-200">
                            {{ $activity->assignee?->name ?? 'Não atribuído' }}
                        </strong>
                    </span>
                    <span>
                        Prazo:
                        <strong class="{{ $activity->isOverdue() ? 'text-red-600 dark:text-red-400' : 'text-slate-800 dark:text-slate-200' }}">
                            {{ $activity->deadline->format('d/m/Y') }}
                        </strong>
                    </span>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-2">
                        DIRETRIZES DA ATIVIDADE
                    </h2>
                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                        {{ $activity->description ?: 'Nenhuma descrição complementar cadastrada para esta tarefa.' }}
                    </p>
                </div>

                @if ($activity->feedback)
                    <div class="mt-6 rounded-xl bg-amber-50/80 dark:bg-amber-950/40 border-l-4 border-amber-500 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-800 dark:text-amber-300">
                            FEEDBACK DO ORIENTADOR ({{ $project->professor->name }})
                        </p>
                        <p class="text-sm text-slate-700 dark:text-slate-200 mt-1">
                            {{ $activity->feedback }}
                        </p>
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-7 shadow-xs">
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white mb-1">
                    Entregas Submetidas ({{ $activity->submissions->count() }})
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-5">
                    Arquivos armazenados com hash único (`$file->hashName()`) e gerenciados pelo `SubmissionObserver`.
                </p>

                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($activity->submissions as $submission)
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">
                                    {{ $submission->original_name }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    Enviado por <strong>{{ $submission->student->name }}</strong>
                                    em {{ $submission->submitted_at->format('d/m/Y H:i') }} • {{ $submission->formattedSize() }}
                                </p>
                                @if ($submission->notes)
                                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-1.5 italic">
                                        "{{ $submission->notes }}"
                                    </p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('submissions.download', $submission) }}"
                                   class="px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-blue-600 hover:text-white text-xs font-bold transition">
                                    Download
                                </a>

                                @if (auth()->id() === $submission->student_id || auth()->id() === $project->professor_id)
                                    <form method="POST" action="{{ route('submissions.destroy', $submission) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-2 rounded-xl bg-red-50 dark:bg-red-950/60 text-red-600 dark:text-red-400 hover:bg-red-100 text-xs font-bold transition cursor-pointer">
                                            Excluir
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 dark:text-slate-400 py-6 text-center">
                            Nenhuma entrega foi submetida para esta tarefa ainda.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            @can('submit', $activity)
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs">
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white mb-1">
                        Submeter Entrega (RF_18)
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-5">
                        Envie o arquivo referente a esta atividade (PDF, DOCX, ZIP, PNG ou JPG até 10 MB).
                    </p>

                    <form method="POST"
                          action="{{ route('projects.activities.submissions.store', [$project, $activity]) }}"
                          enctype="multipart/form-data"
                          class="space-y-4">
                        @csrf

                        <div>
                            <label for="file" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                Arquivo da Entrega *
                            </label>
                            <input type="file"
                                   id="file"
                                   name="file"
                                   required
                                   class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950 dark:file:text-blue-300 cursor-pointer">
                            @error('file')
                                <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                Comentários ou Observações
                            </label>
                            <textarea id="notes"
                                      name="notes"
                                      rows="3"
                                      placeholder="Descreva brevemente o conteúdo desta versão..."
                                      class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 px-4 shadow-sm transition cursor-pointer">
                            Enviar Arquivo
                        </button>
                    </form>
                </div>
            @endcan

            @can('update', $activity)
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs">
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white mb-1">
                        Avaliação do Orientador
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-5">
                        Atualize o status da tarefa ou registre orientações de revisão.
                    </p>

                    <form method="POST" action="{{ route('projects.activities.update-status', [$project, $activity]) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                Novo Status
                            </label>
                            <select id="status"
                                    name="status"
                                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">
                                <option value="todo" @selected($activity->status === 'todo')>A fazer</option>
                                <option value="in_progress" @selected($activity->status === 'in_progress')>Em andamento</option>
                                <option value="delivered" @selected($activity->status === 'delivered')>Entregue</option>
                                <option value="in_review" @selected($activity->status === 'in_review')>Em revisão (Solicitar ajustes)</option>
                                <option value="completed" @selected($activity->status === 'completed')>Concluído (Aprovado)</option>
                            </select>
                        </div>

                        <div>
                            <label for="feedback" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                Parecer / Feedback
                            </label>
                            <textarea id="feedback"
                                      name="feedback"
                                      rows="3"
                                      placeholder="Insira seu parecer sobre o arquivo entregue..."
                                      class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-blue-600 outline-none">{{ old('feedback', $activity->feedback) }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-slate-900 dark:bg-blue-600 hover:bg-slate-800 text-white text-sm font-semibold py-2.5 px-4 shadow-sm transition cursor-pointer">
                            Salvar Avaliação
                        </button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
</x-layouts.app>
