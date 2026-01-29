@csrf

<div class="field">
    <label for="title">Titel *</label>
    <input class="w-full rounded-lg border border-slate-800 bg-slate-950 px-3 py-2 text-sm text-slate-100" id="title" name="title" type="text" value="{{ old('title', $task->title ?? '') }}" required>
    @error('title')
        <div class="text-xs text-red-400">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label for="category_id">Categorie</label>
    <select class="w-full rounded-lg border border-slate-800 bg-slate-950 px-3 py-2 text-sm text-slate-100" id="category_id" name="category_id">
        <option value="">-- Geen categorie --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id', $task->category_id ?? null) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="text-xs text-red-400">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label for="status">Status</label>
    <select class="w-full rounded-lg border border-slate-800 bg-slate-950 px-3 py-2 text-sm text-slate-100" id="status" name="status">
        @php($currentStatus = old('status', $task->status ?? 'todo'))
        <option value="todo" {{ $currentStatus === 'todo' ? 'selected' : '' }}>Todo</option>
        <option value="in_progress" {{ $currentStatus === 'in_progress' ? 'selected' : '' }}>In progress</option>
        <option value="done" {{ $currentStatus === 'done' ? 'selected' : '' }}>Done</option>
    </select>
    @error('status')
        <div class="text-xs text-red-400">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label for="description">Beschrijving</label>
    <textarea class="w-full rounded-lg border border-slate-800 bg-slate-950 px-3 py-2 text-sm text-slate-100" id="description" name="description" rows="4">{{ old('description', $task->description ?? '') }}</textarea>
    @error('description')
        <div class="text-xs text-red-400">{{ $message }}</div>
    @enderror
</div>

