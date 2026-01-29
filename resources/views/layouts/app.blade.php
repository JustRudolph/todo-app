<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { color-scheme: dark; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100">
    <div class="min-h-screen lg:flex">
        <aside class="hidden w-64 flex-col gap-8 border-r border-slate-800 bg-slate-900/70 p-6 lg:flex">
            <a class="flex items-center gap-3 font-semibold hover:text-white" href="{{ route('tasks.index') }}">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white">L</div>
                <div>
                    <div>TODO APP</div>
                    <div class="text-xs text-slate-400">Student dashboard</div>
                </div>
            </a>

            <div class="space-y-6">
                <div class="space-y-2">
                    <a class="flex items-center justify-between rounded-xl {{ request()->routeIs('tasks.index') && !request()->has('category') && !request()->has('status') ? 'bg-blue-600 text-white' : 'bg-slate-900/40 text-slate-300 hover:bg-slate-800/60' }} px-3 py-2 text-sm font-semibold transition-colors" href="{{ route('tasks.index') }}">
                        <span class="inline-flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Alle taken
                        </span>
                        <span class="rounded-full bg-slate-900/70 px-2 text-xs">{{ auth()->user()?->tasks()->count() ?? 0 }}</span>
                    </a>
                    <a class="flex items-center justify-between rounded-xl {{ request()->has('status') && request()->get('status') === 'todo' ? 'bg-blue-600 text-white' : 'bg-slate-900/40 text-slate-300 hover:bg-slate-800/60' }} px-3 py-2 text-sm transition-colors" href="{{ route('tasks.index', ['status' => 'todo']) }}">
                        <span>Todo</span>
                        <span class="rounded-full bg-slate-900/70 px-2 text-xs">{{ auth()->user()?->tasks()->where('status', 'todo')->count() ?? 0 }}</span>
                    </a>
                    <a class="flex items-center justify-between rounded-xl {{ request()->has('status') && request()->get('status') === 'in_progress' ? 'bg-blue-600 text-white' : 'bg-slate-900/40 text-slate-300 hover:bg-slate-800/60' }} px-3 py-2 text-sm transition-colors" href="{{ route('tasks.index', ['status' => 'in_progress']) }}">
                        <span>In progress</span>
                        <span class="rounded-full bg-slate-900/70 px-2 text-xs">{{ auth()->user()?->tasks()->where('status', 'in_progress')->count() ?? 0 }}</span>
                    </a>
                    <a class="flex items-center justify-between rounded-xl {{ request()->has('status') && request()->get('status') === 'done' ? 'bg-blue-600 text-white' : 'bg-slate-900/40 text-slate-300 hover:bg-slate-800/60' }} px-3 py-2 text-sm transition-colors" href="{{ route('tasks.index', ['status' => 'done']) }}">
                        <span>Done</span>
                        <span class="rounded-full bg-slate-900/70 px-2 text-xs">{{ auth()->user()?->tasks()->where('status', 'done')->count() ?? 0 }}</span>
                    </a>
                    <a class="flex items-center justify-between rounded-xl {{ request()->routeIs('tasks.trash') ? 'bg-blue-600 text-white' : 'bg-slate-900/40 text-slate-300 hover:bg-slate-800/60' }} px-3 py-2 text-sm transition-colors" href="{{ route('tasks.trash') }}">
                        <span>Prullenbak</span>
                        <span class="rounded-full bg-slate-900/70 px-2 text-xs">{{ auth()->user()?->tasks()->onlyTrashed()->count() ?? 0 }}</span>
                    </a>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <div class="text-xs uppercase tracking-widest text-slate-500">Categorieën</div>
                        <a class="text-xs text-blue-400 hover:text-blue-300" href="{{ route('categories.index') }}">Beheren</a>
                    </div>
                    <div class="space-y-2 text-sm">
                        @forelse(auth()->user()?->categories()->orderBy('name')->get() ?? [] as $category)
                            <a class="flex items-center justify-between rounded-xl {{ request()->has('category') && request()->get('category') == $category->id ? 'bg-blue-600 text-white' : 'bg-slate-900/40 text-slate-300 hover:bg-slate-800/60' }} px-3 py-2 transition-colors" href="{{ route('tasks.index', ['category' => $category->id]) }}">
                                <span>{{ $category->name }}</span>
                                <span class="rounded-full bg-slate-900/70 px-2 text-xs">{{ $category->tasks()->count() }}</span>
                            </a>
                        @empty
                            <div class="rounded-xl bg-slate-900/40 px-3 py-2 text-xs text-slate-400">
                                Geen categorieën
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="mt-auto border-t border-slate-800 pt-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs text-slate-400">Ingelogd als</div>
                        <div class="text-sm font-semibold">{{ auth()->user()?->name }}</div>
                    </div>
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-500 text-slate-900">
                        {{ strtoupper(substr(auth()->user()?->name ?? '', 0, 2)) }}
                    </div>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a class="rounded-lg border border-slate-700 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('profile.edit') }}">Profiel</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-500" type="submit">Uitloggen</button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="flex-1 px-6 py-8 lg:px-10">
            <div class="space-y-6">
                @if (session('status'))
                    <div class="rounded-xl border border-slate-800 bg-slate-900/70 px-4 py-3 text-sm text-cyan-200">
                        {{ session('status') }}
                    </div>
                @endif
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>

