<?php

namespace App\Http\Controllers;

use App\Models\StreakLog;
use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubtaskController extends Controller
{
    public function store(Request $request, Task $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $task->subtasks()->create($validated);

        return redirect()->route('dashboard', array_merge($request->only(['filter', 'course', 'energy']), ['selected' => $task->id]));
    }

    public function toggle(Request $request, Subtask $subtask): RedirectResponse
    {
        abort_unless($subtask->task->user_id === $request->user()->id, 403);

        $isCompleted = ! $subtask->is_completed;

        $subtask->update([
            'is_completed' => $isCompleted,
        ]);

        if ($isCompleted) {
            StreakLog::recordSubtaskCompleted($request->user());
        }

        return back();
    }

    public function destroy(Request $request, Subtask $subtask): RedirectResponse
    {
        abort_unless($subtask->task->user_id === $request->user()->id, 403);

        $subtask->delete();

        return back();
    }
}
