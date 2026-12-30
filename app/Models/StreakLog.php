<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class StreakLog extends Model
{
    protected $fillable = [
        'user_id',
        'activity_date',
        'xp_earned',
        'login_checked',
        'schedule_checked',
        'task_created_count',
        'subtask_completed_count',
        'task_completed_count',
        'focus_completed_count',
        'claimed_quests',
    ];

    protected $casts = [
        'activity_date' => 'date:Y-m-d',
        'xp_earned' => 'integer',
        'login_checked' => 'boolean',
        'schedule_checked' => 'boolean',
        'task_created_count' => 'integer',
        'subtask_completed_count' => 'integer',
        'task_completed_count' => 'integer',
        'focus_completed_count' => 'integer',
        'claimed_quests' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function forToday(User $user): self
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $log = static::where('user_id', $user->id)
            ->whereDate('activity_date', $today)
            ->first();

        if (! $log) {
            $log = static::create([
                'user_id' => $user->id,
                'activity_date' => $today,
                'xp_earned' => 0,
                'login_checked' => false,
                'schedule_checked' => false,
                'task_created_count' => 0,
                'subtask_completed_count' => 0,
                'task_completed_count' => 0,
                'focus_completed_count' => 0,
                'claimed_quests' => [],
            ]);
        }

        return $log;
    }

    public static function markScheduleChecked(User $user): self
    {
        $log = static::forToday($user);

        if (! $log->schedule_checked) {
            $log->schedule_checked = true;
            $log->save();
        }

        return $log;
    }

    public static function recordTaskCreated(User $user): self
    {
        $log = static::forToday($user);
        $log->increment('task_created_count');

        return $log->fresh();
    }

    public static function recordSubtaskCompleted(User $user): self
    {
        $log = static::forToday($user);
        $log->increment('subtask_completed_count');

        return $log->fresh();
    }

    public static function recordTaskCompleted(User $user): self
    {
        $log = static::forToday($user);
        $log->increment('task_completed_count');

        return $log->fresh();
    }

    public static function recordFocusCompleted(User $user): self
    {
        $log = static::forToday($user);
        $log->increment('focus_completed_count');

        return $log->fresh();
    }
}