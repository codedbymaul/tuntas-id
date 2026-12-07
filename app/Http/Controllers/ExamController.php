<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'exam_name' => ['required', 'string', 'max:50'],
            'exam_date' => ['required', 'date'],
        ]);

        $request->user()->examSetting()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return back();
    }
}