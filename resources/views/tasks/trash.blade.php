<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="text-sm text-slate-400">Prullenbak</div>
                <h1 class="text-3xl font-semibold">Verwijderde taken</h1>
            </div>
            <a class="rounded-xl border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('tasks.index') }}">Terug</a>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
            @if($tasks->count() > 0)
                <div class="space-y-3">
                    @foreach($tasks as $task)
                        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-800 bg-slate-900/50 p-4">
                            <div>
                                <div class="text-base font-semibold">{{ $task->title }}</div>
                                <div class="text-sm text-slate-400">Verwijderd op {{ $task->deleted_at->format('d-m-Y H:i') }}</div>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('tasks.restore', $task->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-500" type="submit">Herstellen</button>
                                </form>
                                <form method="POST" action="{{ route('tasks.forceDelete', $task->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-500" type="submit" onclick="return confirm('Definitief verwijderen?')">Permanent verwijderen</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-sm text-slate-400">De prullenbak is leeg.</div>
            @endif
        </div>
    </div>
</x-app-layout>
