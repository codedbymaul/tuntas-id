<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function bulkStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'names' => ['required', 'string', 'max:10000'],
            'color_theme' => ['required', 'in:auto,blue,green,purple,amber'],
        ], [
            'names.required' => 'Masukkan minimal satu nama mata kuliah.',
            'names.max' => 'Teks yang ditempel terlalu panjang (maksimal 10.000 karakter).',
        ]);

        $rawLines = preg_split('/\r\n|\r|\n/', $validated['names']) ?: [];
        $parsedNames = [];
        $seen = [];
        $duplicateCount = 0;

        $user = $request->user();
        $existingNames = $user->courses()
            ->pluck('name')
            ->map(fn (string $name) => mb_strtolower(trim($name)))
            ->all();
        $existingMap = array_fill_keys($existingNames, true);

        foreach ($rawLines as $line) {
            // Hapus awalan nomor/bullet seperti "1. ", "2) ", "12 - ", "- ", "• "
            $cleaned = preg_replace('/^\s*(?:\d+\s*[\.\)\-:]\s*|[-*•–—]\s+)/u', '', $line) ?? $line;
            // Rapikan tab dan spasi berlebih
            $cleaned = trim(preg_replace('/\s+/u', ' ', $cleaned) ?? $cleaned);

            if ($cleaned === '') {
                continue;
            }

            if (mb_strlen($cleaned) > 100) {
                $cleaned = trim(mb_substr($cleaned, 0, 100));
            }

            $key = mb_strtolower($cleaned);

            if (isset($existingMap[$key]) || isset($seen[$key])) {
                $duplicateCount++;
                continue;
            }

            $seen[$key] = true;
            $parsedNames[] = $cleaned;
        }

        if ($parsedNames === []) {
            $message = $duplicateCount > 0
                ? 'Semua mata kuliah yang ditempel sudah ada di daftar.'
                : 'Tidak ada nama mata kuliah valid yang ditemukan.';

            return back()->withErrors(['names' => $message])->withInput();
        }

        if (count($parsedNames) > 50) {
            return back()->withErrors([
                'names' => 'Maksimal 50 mata kuliah per sekali tambah.',
            ])->withInput();
        }

        $palette = ['blue', 'green', 'purple', 'amber'];
        $startIndex = $user->courses()->count();
        $records = [];

        foreach ($parsedNames as $idx => $name) {
            $color = $validated['color_theme'] === 'auto'
                ? $palette[($startIndex + $idx) % count($palette)]
                : $validated['color_theme'];

            $records[] = [
                'name' => $name,
                'color_theme' => $color,
            ];
        }

        DB::transaction(function () use ($user, $records) {
            $user->courses()->createMany($records);
        });

        $addedCount = count($records);
        $status = "{$addedCount} mata kuliah berhasil ditambahkan.";
        if ($duplicateCount > 0) {
            $status .= " ({$duplicateCount} duplikat dilewati)";
        }

        return back()->with('status', $status);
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