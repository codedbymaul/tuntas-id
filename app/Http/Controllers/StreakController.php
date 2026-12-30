<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use App\Models\StreakLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class StreakController extends Controller
{
    public const QUESTS = [
        'login' => [
            'title' => 'Buka tuntas.id hari ini',
            'description' => 'Check-in harian untuk menjaga ritme belajar.',
            'xp' => 20,
        ],
        'check_schedule' => [
            'title' => 'Cek jadwal kuliah',
            'description' => 'Lihat kelas dan ruangan untuk hari ini.',
            'xp' => 30,
        ],
        'cicil_progress' => [
            'title' => 'Cicil 1 sub-tugas atau tambah 1 tugas',
            'description' => 'Centang satu langkah kecil atau catat tugas baru di Dashboard.',
            'xp' => 40,
        ],
        'complete_task' => [
            'title' => 'Selesaikan minimal 1 tugas',
            'description' => 'Tuntaskan satu tugas di Dashboard sebagai misi puncak harian.',
            'xp' => 60,
        ],
    ];

    public const LEVELS = [
        ['name' => 'Bronze',   'min' => 0,    'next' => 500],
        ['name' => 'Silver',   'min' => 500,  'next' => 1500],
        ['name' => 'Gold',     'min' => 1500, 'next' => 3500],
        ['name' => 'Platinum', 'min' => 3500, 'next' => 7000],
        ['name' => 'Diamond',  'min' => 7000, 'next' => null],
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $today = Carbon::now('Asia/Jakarta');
        $todayStr = $today->toDateString();

        // Auto-tandai check-in harian saat membuka halaman streak
        $todayLog = StreakLog::forToday($user);
        if (! $todayLog->login_checked) {
            $todayLog->login_checked = true;
            $todayLog->save();
        }

        // Ambil seluruh log milik user
        $logs = StreakLog::where('user_id', $user->id)
            ->orderBy('activity_date')
            ->get();

        $activeDates = $logs
            ->filter(fn (StreakLog $row) => $this->isLogActive($row))
            ->map(fn (StreakLog $row) => Carbon::parse($row->activity_date)->toDateString())
            ->unique()
            ->values();

        [$currentStreak, $bestStreak] = $this->calculateStreaks($activeDates->all(), $today);

        $totalXp = (int) $logs->sum('xp_earned');
        $levelInfo = $this->computeLevel($totalXp);

        // Strip 7 hari minggu ini (Senin - Minggu)
        $weekStart = $today->copy()->startOfWeek(Carbon::MONDAY);
        $dayShortNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $activeDateMap = array_flip($activeDates->all());

        $weekDays = collect(range(0, 6))->map(function (int $offset) use ($weekStart, $dayShortNames, $todayStr, $activeDateMap) {
            $date = $weekStart->copy()->addDays($offset);
            $dateStr = $date->toDateString();

            return [
                'label' => $dayShortNames[$offset],
                'day_num' => $date->format('d'),
                'date' => $dateStr,
                'is_today' => $dateStr === $todayStr,
                'is_active' => isset($activeDateMap[$dateStr]),
                'is_future' => $dateStr > $todayStr,
            ];
        });

        // Status Daily Quest
        $claimed = is_array($todayLog->claimed_quests) ? $todayLog->claimed_quests : [];
        $quests = collect(self::QUESTS)->map(function (array $meta, string $key) use ($todayLog, $claimed) {
            $unlocked = match ($key) {
                'login' => $todayLog->login_checked,
                'check_schedule' => $todayLog->schedule_checked,
                'cicil_progress' => $todayLog->subtask_completed_count >= 1 || $todayLog->task_created_count >= 1,
                'complete_task' => $todayLog->task_completed_count >= 1,
                default => false,
            };

            $isClaimed = in_array($key, $claimed, true);

            return [
                'key' => $key,
                'title' => $meta['title'],
                'description' => $meta['description'],
                'xp' => $meta['xp'],
                'unlocked' => $unlocked,
                'claimed' => $isClaimed,
            ];
        })->values();

        $claimedCount = $quests->where('claimed', true)->count();
        $totalQuestCount = $quests->count();
        $isActiveToday = isset($activeDateMap[$todayStr]);

        // Tentukan ekspresi maskot berdasarkan progres
        $mascotMood = 'sleepy';
        $mascotMessage = 'Belum ada XP yang diklaim hari ini. Yuk klaim check-in harian supaya streak tetap nyala!';
        if ($claimedCount === $totalQuestCount || ($isActiveToday && $currentStreak >= 7)) {
            $mascotMood = 'celebrate';
            $mascotMessage = $claimedCount === $totalQuestCount
                ? 'Semua misi harian selesai! Konsistensi kamu mantap hari ini.'
                : "Luar biasa, {$currentStreak} hari berturut-turut aktif!";
        } elseif ($isActiveToday || $claimedCount > 0) {
            $mascotMood = 'active';
            $mascotMessage = "Streak hari ini sudah aman ({$currentStreak} hari). Selesaikan misi lainnya buat tambah XP!";
        }

        // Ringkasan kelas hari ini (kalau model ClassSchedule tersedia)
        $todaySchedules = collect();
        if (class_exists(ClassSchedule::class)) {
            $todaySchedules = ClassSchedule::with('course')
                ->where('user_id', $user->id)
                ->where('day_of_week', $today->dayOfWeekIso)
                ->orderBy('start_time')
                ->get();
        }

        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $todayLabel = $today->format('d') . ' ' . $bulanIndo[(int) $today->format('n')] . ' ' . $today->format('Y');

        return view('streak.index', compact(
            'todayLog',
            'todayLabel',
            'weekDays',
            'currentStreak',
            'bestStreak',
            'totalXp',
            'levelInfo',
            'quests',
            'claimedCount',
            'totalQuestCount',
            'isActiveToday',
            'mascotMood',
            'mascotMessage',
            'todaySchedules'
        ));
    }

    public function claim(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quest' => ['required', 'string', 'in:' . implode(',', array_keys(self::QUESTS))],
        ]);

        $key = $validated['quest'];
        $meta = self::QUESTS[$key];
        $log = StreakLog::forToday($request->user());

        $claimed = is_array($log->claimed_quests) ? $log->claimed_quests : [];
        if (in_array($key, $claimed, true)) {
            return back()->with('status', 'Misi tersebut sudah diklaim hari ini.');
        }

        $isUnlocked = match ($key) {
            'login' => $log->login_checked,
            'check_schedule' => $log->schedule_checked,
            'cicil_progress' => $log->subtask_completed_count >= 1 || $log->task_created_count >= 1,
            'complete_task' => $log->task_completed_count >= 1,
            default => false,
        };

        if (! $isUnlocked) {
            return back()->withErrors(['quest' => 'Selesaikan misi terlebih dahulu sebelum mengklaim XP.']);
        }

        $claimed[] = $key;
        $log->claimed_quests = array_values(array_unique($claimed));
        $log->xp_earned += $meta['xp'];
        $log->save();

        return back()->with('status', "+{$meta['xp']} XP berhasil diklaim dari \"{$meta['title']}\"!");
    }

    public function recordEvent(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:schedule,task,task_created,subtask,focus'],
            'redirect' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $log = match ($validated['type']) {
            'schedule' => StreakLog::markScheduleChecked($user),
            'task' => StreakLog::recordTaskCompleted($user),
            'task_created' => StreakLog::recordTaskCreated($user),
            'subtask' => StreakLog::recordSubtaskCompleted($user),
            'focus' => StreakLog::recordFocusCompleted($user),
        };

        if ($request->boolean('redirect') && $validated['type'] === 'schedule') {
            return redirect()->route('schedule.index');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'xp_earned' => $log->xp_earned,
                'schedule_checked' => $log->schedule_checked,
                'task_created_count' => $log->task_created_count,
                'subtask_completed_count' => $log->subtask_completed_count,
                'task_completed_count' => $log->task_completed_count,
                'focus_completed_count' => $log->focus_completed_count,
            ]);
        }

        return back()->with('status', 'Aktivitas harian berhasil dicatat.');
    }

    private function isLogActive(StreakLog $row): bool
    {
        return $row->xp_earned > 0
            || $row->task_created_count > 0
            || $row->subtask_completed_count > 0
            || $row->task_completed_count > 0
            || $row->focus_completed_count > 0;
    }

    /**
     * @param  array<int, string>  $sortedDateStrings
     * @return array{0: int, 1: int}
     */
    private function calculateStreaks(array $sortedDateStrings, Carbon $today): array
    {
        if (empty($sortedDateStrings)) {
            return [0, 0];
        }

        sort($sortedDateStrings);
        $dateSet = array_flip($sortedDateStrings);

        // Best streak
        $best = 0;
        $run = 0;
        $prev = null;
        foreach ($sortedDateStrings as $dateStr) {
            $current = Carbon::createFromFormat('Y-m-d', $dateStr, 'Asia/Jakarta');
            if ($prev && $prev->copy()->addDay()->toDateString() === $dateStr) {
                $run++;
            } else {
                $run = 1;
            }
            $best = max($best, $run);
            $prev = $current;
        }

        // Current streak (tetap bertahan jika kemarin aktif walau hari ini belum klaim)
        $cursor = null;
        $todayStr = $today->toDateString();
        $yesterdayStr = $today->copy()->subDay()->toDateString();

        if (isset($dateSet[$todayStr])) {
            $cursor = $today->copy();
        } elseif (isset($dateSet[$yesterdayStr])) {
            $cursor = $today->copy()->subDay();
        }

        $current = 0;
        while ($cursor && isset($dateSet[$cursor->toDateString()])) {
            $current++;
            $cursor->subDay();
        }

        return [$current, $best];
    }

    private function computeLevel(int $totalXp): array
    {
        $active = self::LEVELS[0];
        foreach (self::LEVELS as $index => $tier) {
            if ($totalXp >= $tier['min']) {
                $active = $tier;
                $active['next_name'] = self::LEVELS[$index + 1]['name'] ?? null;
            }
        }

        if ($active['next'] === null) {
            return [
                'name' => $active['name'],
                'next_name' => null,
                'xp_to_next' => 0,
                'progress_percent' => 100,
            ];
        }

        $span = max(1, $active['next'] - $active['min']);
        $progress = (int) min(100, max(0, round((($totalXp - $active['min']) / $span) * 100)));

        return [
            'name' => $active['name'],
            'next_name' => $active['next_name'],
            'xp_to_next' => max(0, $active['next'] - $totalXp),
            'progress_percent' => $progress,
        ];
    }
}