<x-layouts.app title="Acesso ao Sistema">
    <div class="max-w-md mx-auto mt-8">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-8">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-blue-600 text-white font-extrabold text-xl mb-4 shadow-sm">
                    A
                </div>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">
                    Entrar no ACALI
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Sistema de Gerenciamento de Projetos de Pesquisa
                </p>
            </div>

            <form method="POST" action="{{ route('login.authenticate') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">
                        E-mail Institucional
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="elena.machado@acali.edu.br"
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">
                        Senha
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="••••••••"
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-400 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>Manter conectado</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 text-sm shadow-sm transition cursor-pointer">
                    Acessar Plataforma
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-3">
                    Contas de Demonstração (DatabaseSeeder)
                </p>
                <div class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 flex items-center justify-between">
                        <div>
                            <span class="font-bold text-blue-600 dark:text-blue-400">Professora:</span>
                            <span class="ml-1 font-mono">elena.machado@acali.edu.br</span>
                        </div>
                        <span class="font-mono text-slate-500">password</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 flex items-center justify-between">
                        <div>
                            <span class="font-bold text-emerald-600 dark:text-emerald-400">Estudante:</span>
                            <span class="ml-1 font-mono">marcos.silva@acali.edu.br</span>
                        </div>
                        <span class="font-mono text-slate-500">password</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
