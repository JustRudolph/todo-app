<x-app-layout>
    @php
        $completedCount = $tasks->where('status', 'done')->count();
        $openCount = $tasks->where('status', '!=', 'done')->count();
        $totalCount = $tasks->count();
        $progress = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;
        $statusLabels = [
            'todo' => 'Todo',
            'in_progress' => 'In progress',
            'done' => 'Done',
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="text-sm text-slate-400">Welkom terug</div>
                <h1 class="text-3xl font-semibold">Jouw taken voor deze week</h1>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a class="rounded-xl bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-500" href="{{ route('tasks.create') }}">Nieuwe taak</a>
                <a class="rounded-xl border border-slate-700 px-5 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('categories.index') }}">Categorieën</a>
                <a class="rounded-xl border border-slate-700 px-5 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('tasks.trash') }}">Prullenbak</a>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-500 text-slate-900">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <div class="text-sm text-slate-400">Deze week af</div>
                <div class="mt-2 text-3xl font-semibold">{{ $completedCount }} taken</div>
                <div class="mt-1 text-sm text-emerald-300">Goed bezig! 🎉</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <div class="text-sm text-slate-400">Openstaande taken</div>
                <div class="mt-2 text-3xl font-semibold">{{ $openCount }} taken</div>
                <div class="mt-1 text-sm text-slate-400">Focus op de feature van deze week.</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <div class="text-sm text-slate-400">Eindproject voortgang</div>
                <div class="mt-2 text-3xl font-semibold">{{ $progress }}%</div>
                <div class="mt-1 text-sm text-slate-400">Nog {{ max(0, 100 - $progress) }}% te gaan.</div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
            <div class="space-y-4">
                @if($categories->count() > 0 || !empty($statusOptions))
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                        <div class="text-sm text-slate-400">Filteren op categorie</div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('tasks.index') }}" class="rounded-full px-4 py-2 text-xs font-semibold {{ !$selectedCategory ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-200' }}">
                                Alles ({{ auth()->user()->tasks()->count() }})
                            </a>
                            @foreach($categories as $category)
                                <a href="{{ route('tasks.index', ['category' => $category->id]) }}" class="rounded-full px-4 py-2 text-xs font-semibold {{ $selectedCategory?->id === $category->id ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-200' }}">
                                    {{ $category->name }} ({{ $category->tasks()->count() }})
                                </a>
                            @endforeach
                        </div>
                        <div class="my-4 h-px w-full bg-slate-800"></div>
                        <div class="text-sm text-slate-400">Filteren op status</div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('tasks.index', ['category' => $selectedCategory?->id]) }}" class="rounded-full px-4 py-2 text-xs font-semibold {{ !$status ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-200' }}">Alle statussen</a>
                            @foreach($statusOptions as $key => $label)
                                <a href="{{ route('tasks.index', ['category' => $selectedCategory?->id, 'status' => $key]) }}" class="rounded-full px-4 py-2 text-xs font-semibold {{ $status === $key ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-200' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold">Taken uit Laravel-traject</h2>
                    <div class="flex gap-2 text-xs font-semibold">
                        <span class="rounded-full bg-slate-800 px-3 py-1 text-slate-200">Laravel</span>
                        <span class="rounded-full bg-slate-800 px-3 py-1 text-slate-200">Periode 2</span>
                    </div>
                </div>

                <div class="mt-4 space-y-4" id="task-list">
                    @forelse ($tasks as $task)
                        <x-task-card :task="$task" :status-labels="$statusLabels" />
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-800 bg-slate-900/40 p-6 text-sm text-slate-400">
                            Nog geen taken{{ $selectedCategory ? ' in deze categorie' : '' }}. Maak je eerste taak aan.
                        </div>
                    @endforelse
                </div>
            </div>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold">Reflectie van deze week</h2>
                    <button class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800" type="button">Canvas upload</button>
                </div>
                <div class="my-4 h-px w-full bg-slate-800"></div>
                <div class="space-y-4 text-sm text-slate-300">
                    <div>
                        <div class="text-xs uppercase tracking-widest text-slate-500">Wat heb ik geleerd?</div>
                        <p>Deze week heb ik geleerd hoe ik filters kan toepassen met Eloquent en hoe ik de UI duidelijk maak voor de gebruiker.</p>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-widest text-slate-500">Wat vond ik lastig?</div>
                        <p>Vooral het combineren van de query met de geselecteerde categorie in de dropdown.</p>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-widest text-slate-500">Volgende stap:</div>
                        <p>Volgende week wil ik mijn API goed testen en nadenken over een eigen eindfeature.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

