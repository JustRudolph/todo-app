<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()
            ->with('subtasks')
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Task $task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description,
                    'status' => $task->status,
                    'category_id' => $task->category_id,
                    'subtask_progress_percent' => $task->subtaskProgressPercent(),
                    'subtasks' => $task->subtasks->map(fn ($subtask) => [
                        'id' => $subtask->id,
                        'title' => $subtask->title,
                        'is_completed' => $subtask->is_completed,
                    ]),
                ];
            });

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:todo,in_progress,done'],
            'category_id' => ['nullable', 'integer'],
        ]);

        if (!empty($validated['category_id'])) {
            $belongsToUser = $request->user()->categories()->whereKey($validated['category_id'])->exists();
            if (! $belongsToUser) {
                return response()->json(['message' => 'Category not found.'], 404);
            }
        }

        $validated['status'] = $validated['status'] ?? 'todo';
        $validated['is_completed'] = $validated['status'] === 'done';
        $validated['user_id'] = $request->user()->id;

        $task = Task::create($validated);

        return response()->json([
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status,
            'category_id' => $task->category_id,
        ], 201);
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'required', 'in:todo,in_progress,done'],
            'category_id' => ['sometimes', 'nullable', 'integer'],
        ]);

        if (array_key_exists('category_id', $validated) && !empty($validated['category_id'])) {
            $belongsToUser = $request->user()->categories()->whereKey($validated['category_id'])->exists();
            if (! $belongsToUser) {
                return response()->json(['message' => 'Category not found.'], 404);
            }
        }

        if (isset($validated['status'])) {
            $validated['is_completed'] = $validated['status'] === 'done';
        }

        $task->update($validated);

        return response()->json([
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status,
            'category_id' => $task->category_id,
        ]);
    }

    public function destroy(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted.']);
    }
}
