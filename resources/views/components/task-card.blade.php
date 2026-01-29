@props(['task', 'statusLabels' => []])

<div class="task-item rounded-2xl border border-slate-800 bg-slate-900/60 p-4 shadow cursor-move" data-task-id="{{ $task->id }}">
    <div class="flex flex-col gap-3">
        <div class="flex items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="text-lg font-semibold text-slate-100">{{ $task->title }}</div>
                @if($task->category)
                    <span class="inline-flex items-center rounded-full bg-slate-800 px-3 py-1 text-xs text-slate-200">
                        {{ $task->category->name }}
                    </span>
                @endif
            </div>
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $task->status === 'done' ? 'bg-emerald-900/60 text-emerald-200' : 'bg-slate-800 text-slate-200' }}">
                {{ $statusLabels[$task->status] ?? 'Todo' }}
            </span>
        </div>

        @if ($task->description)
            <p class="text-sm text-slate-300">{{ $task->description }}</p>
        @endif

        <p class="text-sm text-slate-400">Subtaken: {{ $task->subtaskProgressPercent() }}% voltooid</p>

        <div class="flex flex-wrap items-center gap-3">
            @if($task->status !== 'done')
                <form method="POST" action="{{ route('tasks.done', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500" type="submit">
                        Markeer als done
                    </button>
                </form>
            @endif
            <a class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('tasks.edit', $task) }}">
                Bewerken
            </a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                @csrf
                @method('DELETE')
                <button class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500" type="submit" onclick="return confirm('Weet je zeker dat je deze taak wilt verwijderen?')">
                    Verwijderen
                </button>
            </form>
        </div>
    </div>
</div>
