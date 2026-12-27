<?php

namespace App\Http\Controllers;

use App\Models\ExamSetting;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CalendarExportController extends Controller
{
    public function exportAll(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        $dtStamp = now()->utc()->format('Ymd\THis\Z');
        $events = [];

        $tasks = $user->tasks()
            ->where('is_completed', false)
            ->whereNotNull('deadline')
            ->with('course')
            ->orderBy('deadline')
            ->get();

        foreach ($tasks as $task) {
            $events = array_merge($events, $this->buildTaskEvent($task, $dtStamp));
        }

        $examSetting = $user->examSetting;
        if ($examSetting && $examSetting->exam_date) {
            $events = array_merge($events, $this->buildExamEvent($examSetting, $dtStamp));
        }

        if ($events === []) {
            return back()->withErrors([
                'calendar' => 'Belum ada tugas dengan deadline atau jadwal ujian yang bisa diekspor.',
            ]);
        }

        return $this->icsResponse($events, 'tuntas-id-kalender.ics', 'tuntas.id — Deadline & Ujian');
    }

    public function exportTask(Request $request, Task $task): Response|RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        if (! $task->deadline) {
            return back()->withErrors([
                'calendar' => 'Tugas ini belum memiliki tenggat waktu untuk diekspor.',
            ]);
        }

        $task->loadMissing('course');
        $dtStamp = now()->utc()->format('Ymd\THis\Z');
        $slug = Str::slug($task->title) ?: 'tugas-' . $task->id;

        return $this->icsResponse(
            $this->buildTaskEvent($task, $dtStamp),
            "tuntas-{$slug}.ics",
            $task->title
        );
    }

    public function exportExam(Request $request): Response|RedirectResponse
    {
        $examSetting = $request->user()->examSetting;

        if (! $examSetting || ! $examSetting->exam_date) {
            return back()->withErrors([
                'calendar' => 'Atur jadwal ujian terlebih dahulu sebelum mengekspor.',
            ]);
        }

        $dtStamp = now()->utc()->format('Ymd\THis\Z');
        $slug = Str::slug($examSetting->exam_name) ?: 'ujian';

        return $this->icsResponse(
            $this->buildExamEvent($examSetting, $dtStamp),
            "tuntas-ujian-{$slug}.ics",
            $examSetting->exam_name
        );
    }

    /**
     * @return list<string>
     */
    private function buildTaskEvent(Task $task, string $dtStamp): array
    {
        $start = $task->deadline->copy()->utc();
        $end = $start->copy()->addMinutes(30);

        $details = [];
        if ($task->course) {
            $details[] = 'Mata Kuliah: ' . $task->course->name;
        }
        $details[] = 'Level Energi: ' . ucfirst((string) $task->energy_level);

        if (filled($task->notes)) {
            $details[] = '';
            $details[] = 'Catatan: ' . $task->notes;
        }

        $validUrl = null;
        if (filled($task->reference_link) && filter_var($task->reference_link, FILTER_VALIDATE_URL)) {
            $scheme = strtolower((string) parse_url($task->reference_link, PHP_URL_SCHEME));
            if (in_array($scheme, ['http', 'https'], true)) {
                $validUrl = $task->reference_link;
                $details[] = 'Link Referensi: ' . $validUrl;
            }
        }

        $lines = [
            'BEGIN:VEVENT',
            "UID:task-{$task->id}@tuntas.id",
            "DTSTAMP:{$dtStamp}",
            'DTSTART:' . $start->format('Ymd\THis\Z'),
            'DTEND:' . $end->format('Ymd\THis\Z'),
            'SUMMARY:' . $this->escapeText($task->title),
            'DESCRIPTION:' . $this->escapeText(implode("\n", $details)),
            'STATUS:CONFIRMED',
        ];

        if ($validUrl !== null) {
            $lines[] = 'URL:' . $validUrl;
        }

        return array_merge($lines, [
            'BEGIN:VALARM',
            'TRIGGER:-P1D',
            'ACTION:DISPLAY',
            'DESCRIPTION:' . $this->escapeText('Deadline besok: ' . $task->title),
            'END:VALARM',
            'BEGIN:VALARM',
            'TRIGGER:-PT1H',
            'ACTION:DISPLAY',
            'DESCRIPTION:' . $this->escapeText('Deadline 1 jam lagi: ' . $task->title),
            'END:VALARM',
            'END:VEVENT',
        ]);
    }

    /**
     * @return list<string>
     */
    private function buildExamEvent(ExamSetting $examSetting, string $dtStamp): array
    {
        $startDate = $examSetting->exam_date->copy()->startOfDay();
        $endDateExclusive = $startDate->copy()->addDay();

        return [
            'BEGIN:VEVENT',
            "UID:exam-{$examSetting->id}@tuntas.id",
            "DTSTAMP:{$dtStamp}",
            'DTSTART;VALUE=DATE:' . $startDate->format('Ymd'),
            'DTEND;VALUE=DATE:' . $endDateExclusive->format('Ymd'),
            'SUMMARY:' . $this->escapeText('Ujian: ' . $examSetting->exam_name),
            'DESCRIPTION:' . $this->escapeText('Jadwal ujian yang dicatat di tuntas.id.'),
            'STATUS:CONFIRMED',
            'BEGIN:VALARM',
            'TRIGGER:-P7D',
            'ACTION:DISPLAY',
            'DESCRIPTION:' . $this->escapeText('7 hari lagi ujian: ' . $examSetting->exam_name),
            'END:VALARM',
            'BEGIN:VALARM',
            'TRIGGER:-P1D',
            'ACTION:DISPLAY',
            'DESCRIPTION:' . $this->escapeText('Besok ujian: ' . $examSetting->exam_name),
            'END:VALARM',
            'END:VEVENT',
        ];
    }

    /**
     * @param  list<string>  $events
     */
    private function icsResponse(array $events, string $filename, string $calName): Response
    {
        $rawLines = array_merge([
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//tuntas.id//Student Task Manager//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:' . $this->escapeText($calName),
        ], $events, [
            'END:VCALENDAR',
        ]);

        $folded = array_map(fn (string $line) => $this->foldLine($line), $rawLines);
        $content = implode("\r\n", $folded) . "\r\n";

        return response($content, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function escapeText(string $text): string
    {
        $text = str_replace('\\', '\\\\', $text);
        $text = str_replace([';', ','], ['\\;', '\\,'], $text);

        return str_replace(["\r\n", "\r", "\n"], '\n', $text);
    }

    private function foldLine(string $line): string
    {
        if (strlen($line) <= 75) {
            return $line;
        }

        $chunks = [];
        $current = '';
        $limit = 75;
        $length = mb_strlen($line, 'UTF-8');

        for ($i = 0; $i < $length; $i++) {
            $char = mb_substr($line, $i, 1, 'UTF-8');
            if ($current !== '' && (strlen($current) + strlen($char)) > $limit) {
                $chunks[] = $current;
                $current = ' ' . $char;
                $limit = 75;
            } else {
                $current .= $char;
            }
        }

        if ($current !== '') {
            $chunks[] = $current;
        }

        return implode("\r\n", $chunks);
    }
}