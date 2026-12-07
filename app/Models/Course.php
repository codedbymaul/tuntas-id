<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = ['user_id', 'name', 'color_theme'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function getProgressPercentageAttribute(): int
    {
        $total = $this->tasks_count ?? $this->tasks()->count();
        if ($total === 0) return 0;

        $completed = $this->completed_tasks_count ?? $this->tasks()->where('is_completed', true)->count();
        return (int) round(($completed / $total) * 100);
    }
}