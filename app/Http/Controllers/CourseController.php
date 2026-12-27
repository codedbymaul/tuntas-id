<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'color_theme' => ['required', 'in:blue,green,purple,amber'],
        ]);

        $request->user()->courses()->create($validated);

        return back();
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'color_theme' => ['required', 'in:blue,green,purple,amber'],
        ]);

        $course->update($validated);

        return back()->with('status', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $course->delete();

        return redirect()->route('dashboard');
    }
}