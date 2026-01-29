<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categoryId = $request->query('category');
        $status = $request->query('status');
        
        $query = auth()->user()->tasks();
        
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($status) {
            $query->where('status', $status);
        }
        
        $tasks = $query->orderBy('order')->orderByDesc('created_at')->get();
        $categories = auth()->user()->categories()->orderBy('name')->get();
        $selectedCategory = $categoryId ? auth()->user()->categories()->find($categoryId) : null;

        $statusOptions = [
            'todo' => 'Todo',
            'in_progress' => 'In progress',
            'done' => 'Done',
        ];

        return view('tasks.index', compact('tasks', 'categories', 'selectedCategory', 'statusOptions', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = auth()->user()->categories()->orderBy('name')->get();
        return view('tasks.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'status' => ['nullable', 'in:todo,in_progress,done'],
        ]);

        $validated['status'] = $validated['status'] ?? 'todo';
        $validated['is_completed'] = $validated['status'] === 'done';
        $validated['user_id'] = auth()->id();

        Task::create($validated);

        return redirect()->route('tasks.index')->with('status', 'Taak aangemaakt.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return redirect()->route('tasks.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        
        $task->load('subtasks');
        $categories = auth()->user()->categories()->orderBy('name')->get();

        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:todo,in_progress,done'],
        ]);

        $validated['is_completed'] = $validated['status'] === 'done';

        $task->update($validated);

        return redirect()->route('tasks.index')->with('status', 'Taak bijgewerkt.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Taak verwijderd.');
    }

    /**
     * Mark a task as done.
     */
    public function markDone(Task $task)
    {
        $this->authorize('update', $task);

        $task->update([
            'status' => 'done',
            'is_completed' => true,
        ]);

        return redirect()->route('tasks.index')->with('status', 'Taak gemarkeerd als afgerond.');
    }

    /**
     * Display soft deleted tasks (trash).
     */
    public function trash()
    {
        $tasks = auth()->user()->tasks()->onlyTrashed()->orderByDesc('deleted_at')->get();

        return view('tasks.trash', compact('tasks'));
    }

    /**
     * Restore a soft deleted task.
     */
    public function restore(int $task)
    {
        $trashedTask = auth()->user()->tasks()->onlyTrashed()->where('id', $task)->firstOrFail();

        $trashedTask->restore();

        return redirect()->route('tasks.trash')->with('status', 'Taak hersteld.');
    }

    /**
     * Permanently delete a soft deleted task.
     */
    public function forceDelete(int $task)
    {
        $trashedTask = auth()->user()->tasks()->onlyTrashed()->where('id', $task)->firstOrFail();

        $trashedTask->forceDelete();

        return redirect()->route('tasks.trash')->with('status', 'Taak definitief verwijderd.');
    }

    /**
     * Reorder tasks.
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'integer', 'exists:tasks,id'],
        ]);

        foreach ($validated['order'] as $index => $taskId) {
            $task = auth()->user()->tasks()->findOrFail($taskId);
            $task->update(['order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
