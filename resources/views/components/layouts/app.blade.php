<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Painel' }} — {{ config('app.name', 'ACALI') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = { darkMode: 'class' }
        </script>
    @endif

    <script>
        if (localStorage.getItem('acali_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
        function toggleAcaliTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('acali_theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('acali_theme', 'dark');
            }
        }
    </script>
</head>
<body class="min-h-full flex flex-col bg-[#F8FAFC] dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased transition-colors duration-200">

    <header class="bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 sticky top-0 z-30">
        <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-2xl font-extrabold tracking-tight text-blue-700 dark:text-blue-400">
                    <span>ACALI</span>
                </a>

                @auth
                    <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                        <a href="{{ route('projects.index') }}"
                           class="{{ request()->routeIs('projects.*') ? 'text-blue-600 dark:text-blue-400 font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }} transition">
                            Meus Projetos
                        </a>

                        @can('create', \App\Models\Project::class)
                            <a href="{{ route('projects.create') }}"
                               class="text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition">
                                + Novo Projeto
                            </a>
                        @endcan
                    </nav>
                @endauth
            </div>

            <div class="flex items-center gap-4">

                <button type="button" onclick="toggleAcaliTheme()"
                        title="Alternar tema Claro/Escuro"
                        class="p-2 rounded-lg text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                </button>

                @auth
                    <div class="flex items-center gap-3 pl-3 border-l border-slate-200 dark:border-slate-700">
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 leading-none">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                {{ auth()->user()->isProfessor() ? 'Professor(a) Pesquisador(a)' : 'Estudante Orientando(a)' }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center shadow-sm">
                            {{ auth()->user()->initials() }}
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="text-xs font-medium text-slate-500 hover:text-red-600 dark:text-slate-400 dark:hover:text-red-400 px-2.5 py-1.5 rounded-lg hover:bg-red-50 dark:hover:bg-red-950/40 transition">
                                Sair
                            </button>
                        </form>
                    </div>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                        Entrar
                    </a>
                @endguest
            </div>
        </div>
    </header>

    <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-4">
        @if (session('success'))
            <div class="mb-4 rounded-xl bg-slate-900 dark:bg-emerald-950 text-white px-5 py-3.5 shadow-lg flex items-center justify-between border border-slate-800 dark:border-emerald-800 transition-all">
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-blue-600 dark:bg-emerald-500 flex items-center justify-center text-xs font-bold">✓</span>
                    <div>
                        <p class="text-sm font-semibold">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-xl bg-red-50 dark:bg-red-950/60 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-5 py-3.5 flex items-center gap-3">
                <span class="w-6 h-6 rounded-full bg-red-600 text-white flex items-center justify-center text-xs font-bold">!</span>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif
    </div>

    <main class="flex-1 container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>

    <footer class="bg-white dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 mt-16">
        <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400 dark:text-slate-500">
            <div>
                <span class="font-bold text-slate-500 dark:text-slate-400">ACALI</span> © 2026 Repositório de Pesquisa. V2.4.0
            </div>
            <div class="flex items-center gap-6 font-medium text-slate-500 dark:text-slate-400">
                <span>Documentação</span>
                <span>Suporte</span>
                <span>Privacidade</span>
            </div>
        </div>
    </footer>
</body>
</html>
