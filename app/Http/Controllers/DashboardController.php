<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = $request->query('filter', 'all');
        $courseId = $request->query('course');
        $energy = $request->query('energy');
        $search = $request->query('search');
        $sort = $request->query('sort', 'deadline'); // deadline, latest

        $courses = Course::where('user_id', $user->id)
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => fn ($q) => $q->where('is_completed', true),
            ])
            ->get();

        $query = Task::where('user_id', $user->id)
            ->with(['course', 'subtasks'])
            ->byEnergy($energy);

        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }

        if ($filter === 'today') {
            $query->today();
        } elseif ($filter === 'week') {
            $query->thisWeek();
        } elseif ($filter === 'panic') {
            $query->panicMode();
        } elseif ($filter === 'completed') {
            $query->where('is_completed', true);
        }

        $query->orderBy('is_completed');

        if ($filter === 'completed') {
            $query->latest('updated_at');
        } elseif ($sort === 'latest') {
            $query->latest();
        } else {
            $query->orderByRaw('deadline IS NULL, deadline ASC')->latest();
        }

        $tasks = $query->get();

        $activeTasks = $tasks->where('is_completed', false)->values();
        $completedTasks = $tasks->where('is_completed', true)->values();

        $selectedTask = null;
        if ($request->filled('selected')) {
            $selectedTask = Task::where('user_id', $user->id)
                ->with(['course', 'subtasks'])
                ->find($request->query('selected'));
        }
        $selectedTask ??= $activeTasks->first() ?? $completedTasks->first();

        $totalAll = Task::where('user_id', $user->id)->count();
        $totalCompleted = Task::where('user_id', $user->id)->where('is_completed', true)->count();

        $stats = [
            'today_count' => Task::where('user_id', $user->id)->where('is_completed', false)->today()->count(),
            'week_count' => Task::where('user_id', $user->id)->where('is_completed', false)->thisWeek()->count(),
            'all_active_count' => Task::where('user_id', $user->id)->where('is_completed', false)->count(),
            'panic_count' => Task::where('user_id', $user->id)->panicMode()->count(),
            'total_all' => $totalAll,
            'total_completed' => $totalCompleted,
            'completion_rate' => $totalAll > 0 ? (int) round(($totalCompleted / $totalAll) * 100) : 0,
        ];

        $whatsappLines = ["*Daftar Tugas Aktif (tuntas.id)*", ""];
        if ($activeTasks->isEmpty()) {
            $whatsappLines[] = "Semua tugas sudah beres!";
        } else {
            foreach ($activeTasks as $index => $task) {
                $courseLabel = $task->course ? "[{$task->course->name}] " : "";
                $deadlineLabel = $task->deadline ? " — Deadline: " . $task->deadline->translatedFormat('d M, H:i') : "";
                $whatsappLines[] = ($index + 1) . ". {$courseLabel}{$task->title}{$deadlineLabel}";
            }
        }
        $whatsappText = implode("\n", $whatsappLines);

        return view('dashboard', [
            'courses' => $courses,
            'activeTasks' => $activeTasks,
            'completedTasks' => $completedTasks,
            'selectedTask' => $selectedTask,
            'examSetting' => $user->examSetting,
            'stats' => $stats,
            'filter' => $filter,
            'currentCourseId' => $courseId,
            'currentEnergy' => $energy,
            'search' => $search,
            'sort' => $sort,
            'whatsappText' => $whatsappText,
        ]);
    }
}