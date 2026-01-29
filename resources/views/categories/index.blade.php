<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="text-sm text-slate-400">Categorieën</div>
                <h1 class="text-3xl font-semibold">Jouw categorieën</h1>
            </div>
            <div class="flex flex-wrap gap-3">
                <a class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500" href="{{ route('categories.create') }}">Nieuwe categorie</a>
                <a class="rounded-xl border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('tasks.index') }}">Terug naar taken</a>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
            @if($categories->count() > 0)
                <div class="space-y-3">
                    @foreach($categories as $category)
                        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-800 bg-slate-900/50 p-4">
                            <div>
                                <div class="text-base font-semibold">{{ $category->name }}</div>
                                <div class="text-sm text-slate-400">{{ $category->tasks()->count() }} taken</div>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <a class="rounded-lg border border-slate-700 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('categories.edit', $category) }}">Bewerken</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-500" type="submit" onclick="return confirm('Weet je zeker dat je deze categorie wilt verwijderen?')">Verwijderen</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-sm text-slate-400">Nog geen categorieën. Maak je eerste categorie aan.</div>
            @endif
        </div>
    </div>
</x-app-layout>
