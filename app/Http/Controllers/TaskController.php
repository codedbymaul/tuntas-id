<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'course_id' => [
                'nullable',
                Rule::exists('courses', 'id')->where('user_id', $request->user()->id),
            ],
            'deadline' => ['nullable', 'date'],
            'energy_level' => ['required', 'in:ringan,sedang,berat'],
        ]);

        $task = $request->user()->tasks()->create($validated);

        return redirect()->route('dashboard', ['selected' => $task->id])
            ->with('status', 'Tugas baru berhasil ditambahkan.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        abort_unless((int) $task->user_id === (int) $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'course_id' => [
                'nullable',
                Rule::exists('courses', 'id')->where('user_id', $request->user()->id),
            ],
            'deadline' => ['nullable', 'date'],
            'energy_level' => ['required', 'in:ringan,sedang,berat'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'reference_link' => ['nullable', 'url:http,https', 'max:500'],
        ]);

        $task->update($validated);

        return back()->with('status', 'Detail tugas berhasil diperbarui.');
    }

    public function toggle(Request $request, Task $task): RedirectResponse
    {
        abort_unless((int) $task->user_id === (int) $request->user()->id, 403);

        $task->update([
            'is_completed' => ! $task->is_completed,
        ]);

        return back();
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        abort_unless((int) $task->user_id === (int) $request->user()->id, 403);

        $task->delete();

        return redirect()->route('dashboard')
            ->with('status', 'Tugas telah dihapus.');
    }
}