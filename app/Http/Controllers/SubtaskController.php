<?php

namespace App\Http\Controllers;

use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Http\Request;

class SubtaskController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $ownedTask = auth()->user()->tasks()->where('id', $task->id)->firstOrFail();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $ownedTask->subtasks()->create($validated);

        return redirect()->route('tasks.edit', $ownedTask)->with('status', 'Subtaak toegevoegd.');
    }

    public function toggle(Task $task, Subtask $subtask)
    {
        $ownedTask = auth()->user()->tasks()->where('id', $task->id)->firstOrFail();
        $ownedSubtask = $ownedTask->subtasks()->where('id', $subtask->id)->firstOrFail();

        $ownedSubtask->update([
            'is_completed' => ! $ownedSubtask->is_completed,
        ]);

        return redirect()->route('tasks.edit', $ownedTask)->with('status', 'Subtaak bijgewerkt.');
    }

    public function destroy(Task $task, Subtask $subtask)
    {
        $ownedTask = auth()->user()->tasks()->where('id', $task->id)->firstOrFail();
        $ownedSubtask = $ownedTask->subtasks()->where('id', $subtask->id)->firstOrFail();

        $ownedSubtask->delete();

        return redirect()->route('tasks.edit', $ownedTask)->with('status', 'Subtaak verwijderd.');
    }
}
