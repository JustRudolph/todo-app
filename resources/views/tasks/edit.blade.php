<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="text-sm text-slate-400">Taak bewerken</div>
                <h1 class="text-3xl font-semibold">Pas je taak aan</h1>
            </div>
            <a class="rounded-xl border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('tasks.index') }}">Terug</a>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
            <form class="space-y-4" method="POST" action="{{ route('tasks.update', $task) }}">
                @method('PUT')
                @include('tasks._form', ['task' => $task])
                <div class="flex gap-3">
                    <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500" type="submit">Bijwerken</button>
                </div>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold">Subtaken</h2>
                <span class="rounded-full bg-slate-800 px-3 py-1 text-xs text-slate-200">{{ $task->subtaskProgressPercent() }}% voltooid</span>
            </div>

            <form class="mt-4 flex flex-wrap gap-3" method="POST" action="{{ route('subtasks.store', $task) }}">
                @csrf
                <input class="flex-1 rounded-lg border border-slate-800 bg-slate-950 px-3 py-2 text-sm text-slate-100" type="text" name="title" placeholder="Nieuwe subtaak" required>
                <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500" type="submit">Toevoegen</button>
            </form>

            @if($task->subtasks->count() > 0)
                <div class="mt-4 space-y-3">
                    @foreach($task->subtasks as $subtask)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-800 bg-slate-900/50 p-3">
                            <div class="flex items-center gap-3">
                                <form method="POST" action="{{ route('subtasks.toggle', [$task, $subtask]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="rounded-lg border border-slate-700 px-3 py-2 text-xs text-slate-200 hover:bg-slate-800" type="submit">
                                        {{ $subtask->is_completed ? '✔' : '○' }}
                                    </button>
                                </form>
                                <div class="text-sm font-semibold">{{ $subtask->title }}</div>
                                <span class="rounded-full px-3 py-1 text-xs {{ $subtask->is_completed ? 'bg-emerald-900/60 text-emerald-200' : 'bg-slate-800 text-slate-200' }}">
                                    {{ $subtask->is_completed ? 'Afgerond' : 'Open' }}
                                </span>
                            </div>
                            <form method="POST" action="{{ route('subtasks.destroy', [$task, $subtask]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-500" type="submit">Verwijderen</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-4 text-sm text-slate-400">Nog geen subtaken. Voeg er een toe.</div>
            @endif
        </div>
    </div>
</x-app-layout>
