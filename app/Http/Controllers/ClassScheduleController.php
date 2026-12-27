<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassScheduleController extends Controller
{
    public const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $courses = $user->courses()->orderBy('name')->get();

        $schedules = $user->classSchedules()
            ->with('course')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->orderBy('id')
            ->get()
            ->groupBy('day_of_week');

        $todayDayOfWeek = now()->dayOfWeekIso; // 1 = Senin .. 7 = Minggu

        return view('schedule.index', [
            'days' => self::DAYS,
            'courses' => $courses,
            'schedulesByDay' => $schedules,
            'todayDayOfWeek' => $todayDayOfWeek,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(fn ($query) => $query->where('user_id', $user->id)),
            ],
            'day_of_week' => ['required', 'integer', 'between:1,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:100'],
            'lecturer' => ['nullable', 'string', 'max:120'],
        ], [
            'course_id.required' => 'Pilih mata kuliah terlebih dahulu.',
            'course_id.exists' => 'Mata kuliah tidak valid.',
            'end_time.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        $user->classSchedules()->create($validated);

        return back()->with('status', 'Jadwal kuliah berhasil ditambahkan.');
    }

        public function bulkStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'entries' => ['required', 'string', 'max:20000'],
        ], [
            'entries.required' => 'Masukkan minimal satu baris jadwal kuliah.',
            'entries.max' => 'Teks jadwal terlalu panjang (maksimal 20.000 karakter).',
        ]);

        $dayLookup = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'jum\'at' => 5,
            'sabtu' => 6,
        ];

        $user = $request->user();
        $coursesByKey = [];
        foreach ($user->courses()->get() as $course) {
            $key = $this->normalizeCourseKey((string) $course->name);
            if ($key !== '' && ! isset($coursesByKey[$key])) {
                $coursesByKey[$key] = $course->id;
            }
        }

        $rawLines = preg_split('/\r\n|\r|\n/', $validated['entries']) ?: [];
        $records = [];
        $skippedLines = [];
        $lastCourseId = null;
        $now = now();

        foreach ($rawLines as $index => $line) {
            $lineNumber = $index + 1;
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            // Cek apakah baris hanya berisi slot jadwal lanjutan: "Hari, 07:30 s.d 09:10 @ R.501"
            if (preg_match('/^(Senin|Selasa|Rabu|Kamis|Jum\'?at|Sabtu)\s*,\s*(\d{1,2}[:.]\d{2})\s*(?:s\.?d\.?|sampai|-|–|—)\s*(\d{1,2}[:.]\d{2})(?:\s*@\s*(.+))?$/iu', $trimmed, $slotMatch)) {
                if ($lastCourseId === null) {
                    $skippedLines[] = "Baris {$lineNumber} (jadwal lanjutan tanpa mata kuliah di baris sebelumnya)";
                    continue;
                }

                $dayOfWeek = $dayLookup[mb_strtolower($slotMatch[1])] ?? null;
                $startTime = $this->normalizeTime(str_replace('.', ':', $slotMatch[2]));
                $endTime = $this->normalizeTime(str_replace('.', ':', $slotMatch[3]));
                $room = isset($slotMatch[4]) && trim($slotMatch[4]) !== ''
                    ? mb_substr(trim($slotMatch[4]), 0, 100)
                    : null;

                if ($dayOfWeek === null || $startTime === null || $endTime === null || $endTime <= $startTime) {
                    $skippedLines[] = "Baris {$lineNumber} (format hari atau jam tidak valid)";
                    continue;
                }

                $records[] = [
                    'user_id' => $user->id,
                    'course_id' => $lastCourseId,
                    'day_of_week' => $dayOfWeek,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'room' => $room,
                    'lecturer' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                continue;
            }

            // Cek format baris tabel kampus: "1 [tab] RPLHR1022 [tab] BAHASA INGGRIS 1 ... [tab] Jumat, 07:30 s.d 10:00 @ R.502"
            if (preg_match('/^(Senin|Selasa|Rabu|Kamis|Jum\'?at|Sabtu)\s*,\s*(\d{1,2}[:.]\d{2})\s*(?:s\.?d\.?|sampai|-|–|—)\s*(\d{1,2}[:.]\d{2})(?:\s*@\s*(.+))?$/iu', $trimmed) === 0
                && preg_match('/^(.+?)\s+(Senin|Selasa|Rabu|Kamis|Jum\'?at|Sabtu)\s*,\s*(\d{1,2}[:.]\d{2})\s*(?:s\.?d\.?|sampai|-|–|—)\s*(\d{1,2}[:.]\d{2})(?:\s*@\s*(.+))?$/iu', $trimmed, $rowMatch)) {

                $prefix = trim($rowMatch[1]);
                $dayOfWeek = $dayLookup[mb_strtolower($rowMatch[2])] ?? null;
                $startTime = $this->normalizeTime(str_replace('.', ':', $rowMatch[3]));
                $endTime = $this->normalizeTime(str_replace('.', ':', $rowMatch[4]));
                $room = isset($rowMatch[5]) && trim($rowMatch[5]) !== ''
                    ? mb_substr(trim($rowMatch[5]), 0, 100)
                    : null;

                if ($dayOfWeek === null || $startTime === null || $endTime === null || $endTime <= $startTime) {
                    $skippedLines[] = "Baris {$lineNumber} (format hari atau jam tidak valid)";
                    continue;
                }

                $matchedCourseId = $this->findCourseIdFromRowPrefix($prefix, $coursesByKey);
                if ($matchedCourseId === null) {
                    $skippedLines[] = "Baris {$lineNumber} (mata kuliah belum cocok dengan daftar matkul kamu)";
                    continue;
                }

                $lastCourseId = $matchedCourseId;

                $records[] = [
                    'user_id' => $user->id,
                    'course_id' => $matchedCourseId,
                    'day_of_week' => $dayOfWeek,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'room' => $room,
                    'lecturer' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                continue;
            }

            // Fallback format pemisah pipa "|": Hari | Jam | Mata Kuliah | Ruang | Dosen
            $parts = array_map(fn (string $part) => trim($part), explode('|', $trimmed));
            if (count($parts) >= 3) {
                $dayKey = mb_strtolower(preg_replace('/\s+/u', ' ', $parts[0]) ?? $parts[0]);
                $dayOfWeek = $dayLookup[$dayKey] ?? null;
                $timeRange = preg_replace('/\s*(?:s\.?d\.?|-|–—to)\s*/iu', '-', $parts[1]) ?? $parts[1];

                if ($dayOfWeek !== null && preg_match('/^(\d{1,2}[:.]\d{2})-(\d{1,2}[:.]\d{2})$/', $timeRange, $matches)) {
                    $startTime = $this->normalizeTime(str_replace('.', ':', $matches[1]));
                    $endTime = $this->normalizeTime(str_replace('.', ':', $matches[2]));
                    $courseId = $coursesByKey[$this->normalizeCourseKey($parts[2])] ?? null;

                    if ($startTime !== null && $endTime !== null && $endTime > $startTime && $courseId !== null) {
                        $lastCourseId = $courseId;
                        $records[] = [
                            'user_id' => $user->id,
                            'course_id' => $courseId,
                            'day_of_week' => $dayOfWeek,
                            'start_time' => $startTime,
                            'end_time' => $endTime,
                            'room' => isset($parts[3]) && $parts[3] !== '' ? mb_substr($parts[3], 0, 100) : null,
                            'lecturer' => isset($parts[4]) && $parts[4] !== '' ? mb_substr($parts[4], 0, 120) : null,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        continue;
                    }
                }
            }

            $skippedLines[] = "Baris {$lineNumber} (format tidak dikenali)";
        }

        if ($records === []) {
            $reason = $skippedLines !== [] ? ' (' . implode('; ', $skippedLines) . ')' : '';

            return back()->withErrors([
                'entries' => 'Tidak ada baris jadwal valid yang bisa disimpan' . $reason . '.',
            ])->withInput();
        }

        ClassSchedule::insert($records);

        $addedCount = count($records);
        $message = "{$addedCount} jadwal kuliah berhasil ditambahkan.";
        if ($skippedLines !== []) {
            $message .= ' ' . count($skippedLines) . ' baris dilewati: ' . implode('; ', $skippedLines) . '.';
        }

        return back()->with('status', $message);
    }

    /**
     * @param  array<string, int>  $coursesByKey
     */
    private function findCourseIdFromRowPrefix(string $prefix, array $coursesByKey): ?int
    {
        $normalizedPrefix = $this->normalizeCourseKey($prefix);

        foreach ($coursesByKey as $courseKey => $courseId) {
            if ($courseKey !== '' && str_contains($normalizedPrefix, $courseKey)) {
                return $courseId;
            }
        }

        return null;
    }

    private function normalizeCourseKey(string $text): string
    {
        $clean = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', mb_strtolower($text)) ?? mb_strtolower($text);

        return trim(preg_replace('/\s+/u', ' ', $clean) ?? $clean);
    }


    public function destroy(Request $request, ClassSchedule $schedule): RedirectResponse
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);

        $schedule->delete();

        return back()->with('status', 'Jadwal kuliah dihapus.');
    }

    private function normalizeTime(string $time): ?string
    {
        $parts = explode(':', $time);
        if (count($parts) !== 2) {
            return null;
        }

        $hour = (int) $parts[0];
        $minute = (int) $parts[1];

        if ($hour < 0 || $hour > 23 || $minute < 0 || $minute > 59) {
            return null;
        }

        return sprintf('%02d:%02d', $hour, $minute);
    }
}