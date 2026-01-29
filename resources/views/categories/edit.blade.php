<x-app-layout>
    <div class="stack">
        <div class="row-between">
            <div>
                <div class="eyebrow">Categorie bewerken</div>
                <h1>Pas je categorie aan</h1>
            </div>
            <a class="btn btn-secondary" href="{{ route('categories.index') }}">Terug</a>
        </div>

        <div class="card stack">
            <form class="stack" method="POST" action="{{ route('categories.update', $category) }}">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="name">Naam *</label>
                    <input class="input" id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required>
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row">
                    <button class="btn" type="submit">Bijwerken</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
