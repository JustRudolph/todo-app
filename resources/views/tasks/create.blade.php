<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="text-sm text-slate-400">Nieuwe taak</div>
                <h1 class="text-3xl font-semibold">Taak aanmaken</h1>
            </div>
            <a class="rounded-xl border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('tasks.index') }}">Terug</a>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
            <form class="space-y-4" method="POST" action="{{ route('tasks.store') }}">
                @include('tasks._form')
                <div class="flex gap-3">
                    <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500" type="submit">Opslaan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
