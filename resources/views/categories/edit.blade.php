<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="text-sm text-slate-400">Categorie bewerken</div>
                <h1 class="text-3xl font-semibold">Pas je categorie aan</h1>
            </div>
            <a class="rounded-xl border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800" href="{{ route('categories.index') }}">Terug</a>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
            <form class="space-y-4" method="POST" action="{{ route('categories.update', $category) }}">
                @csrf
                @method('PUT')
                <div class="space-y-2">
                    <label class="text-sm text-slate-300" for="name">Naam *</label>
                    <input class="w-full rounded-lg border border-slate-800 bg-slate-950 px-3 py-2 text-sm text-slate-100" id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required>
                    @error('name')
                        <div class="text-xs text-red-400">{{ $message }}</div>
                    @enderror
                </div>
                <div class="flex gap-3">
                    <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500" type="submit">Bijwerken</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
